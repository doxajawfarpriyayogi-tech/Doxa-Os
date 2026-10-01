<?php

namespace App\Services\Lead;

use App\DTOs\Lead\CreateLeadDTO;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MetaLeadImportService
{
    protected int $defaultBusinessId;

    public function __construct(
        protected LeadIngestionService $leadIngestionService,
        protected MetaLeadService $metaService
    ) {
        $this->defaultBusinessId = (int) config('services.meta.default_business_id', 1);
    }

    /**
     * Import Meta Lead Ad enquiries from a CSV file or raw CSV string.
     *
     * @param  UploadedFile|string  $source  Uploaded file object or raw CSV string.
     * @param  array  $options  Import configuration options.
     * @return array  Import statistics and report.
     */
    public function importCsv(UploadedFile|string $source, array $options = []): array
    {
        $businessId = (int) ($options['business_id'] ?? $this->defaultBusinessId);
        $defaultCampaignId = !empty($options['campaign_id']) ? (int) $options['campaign_id'] : null;
        $defaultCampaignName = !empty($options['campaign_name']) ? trim($options['campaign_name']) : null;
        $assignmentMode = $options['assigned_to'] ?? 'round_robin'; // 'round_robin', user_id, or 'unassigned'
        $duplicateAction = $options['duplicate_action'] ?? 'skip'; // 'skip', 'create', 'update'
        $defaultTemperature = (isset($options['temperature']) && in_array($options['temperature'], ['COLD', 'WARM', 'HOT']))
            ? $options['temperature']
            : 'HOT';

        // 1. Prepare stream or file handle
        $tempFile = null;
        if ($source instanceof UploadedFile) {
            $handle = fopen($source->getRealPath(), 'r');
        } elseif (is_string($source) && file_exists($source)) {
            $handle = fopen($source, 'r');
        } else {
            // Raw CSV string
            $tempFile = tmpfile();
            fwrite($tempFile, (string) $source);
            rewind($tempFile);
            $handle = $tempFile;
        }

        if (!$handle) {
            return [
                'success' => false,
                'message' => 'Unable to read the CSV lead file.',
                'total' => 0,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['File could not be opened.'],
            ];
        }

        // 2. Read first line to detect delimiter and clean BOM
        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return [
                'success' => false,
                'message' => 'The uploaded file is empty.',
                'total' => 0,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['Empty file.'],
            ];
        }

        // Strip UTF-8 BOM
        $bom = pack('H*', 'EFBBBF');
        $firstLine = preg_replace("/^$bom/", '', $firstLine);

        $delimiter = $this->detectDelimiter($firstLine);
        $headers = str_getcsv($firstLine, $delimiter);

        if (empty($headers) || count($headers) === 0) {
            fclose($handle);
            return [
                'success' => false,
                'message' => 'Could not parse headers from CSV file.',
                'total' => 0,
                'imported' => 0,
                'skipped' => 0,
                'errors' => ['No headers detected.'],
            ];
        }

        // Normalize headers mapping
        $headerMap = $this->mapHeaders($headers);

        $totalRows = 0;
        $importedCount = 0;
        $skippedCount = 0;
        $errorCount = 0;
        $errors = [];
        $importedLeads = [];
        $campaignsTracked = [];

        // 3. Resolve default campaign if provided by name
        if (!$defaultCampaignId && !empty($defaultCampaignName)) {
            $camp = Campaign::firstOrCreate(
                ['name' => $defaultCampaignName, 'business_id' => $businessId],
                ['platform' => 'facebook', 'status' => 'ACTIVE', 'type' => 'LEAD_GENERATION']
            );
            $defaultCampaignId = $camp->id;
            $campaignsTracked[$camp->name] = true;
        }

        // 4. Iterate through CSV rows
        $rowNum = 1;
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNum++;

            // Skip empty rows
            if (empty(array_filter($row, fn($v) => !is_null($v) && trim((string)$v) !== ''))) {
                continue;
            }

            $totalRows++;

            try {
                $leadData = $this->extractRowData($row, $headerMap, $headers);

                // Phone number validation & cleaning
                $phone = $this->cleanPhone($leadData['phone'] ?? '');
                if (empty($phone)) {
                    $errorCount++;
                    $errors[] = "Row {$rowNum}: Skipped due to missing or invalid phone number.";
                    continue;
                }

                // Lead Name
                $name = trim($leadData['name'] ?? '');
                if (empty($name)) {
                    $name = 'Meta Lead ' . substr($phone, -4);
                }

                $metaLeadgenId = $leadData['meta_leadgen_id'] ?? null;
                if (!empty($metaLeadgenId)) {
                    $metaLeadgenId = preg_replace('/^l:/i', '', trim($metaLeadgenId));
                }

                // Idempotency / Duplicate Check
                $existingLead = null;
                if (!empty($metaLeadgenId)) {
                    $existingLead = Lead::withoutGlobalScopes()
                        ->where('meta_leadgen_id', $metaLeadgenId)
                        ->first();
                }

                if (!$existingLead) {
                    $existingLead = Lead::withoutGlobalScopes()
                        ->where('business_id', $businessId)
                        ->where('phone', $phone)
                        ->first();
                }

                if ($existingLead) {
                    if ($duplicateAction === 'skip') {
                        $skippedCount++;
                        continue;
                    } elseif ($duplicateAction === 'update') {
                        $existingLead->update([
                            'email' => $leadData['email'] ?? $existingLead->email,
                            'city' => $leadData['city'] ?? $existingLead->city,
                            'state' => $leadData['state'] ?? $existingLead->state,
                            'company_name' => $leadData['company_name'] ?? $existingLead->company_name,
                        ]);
                        $skippedCount++;
                        continue;
                    }
                    // if 'create', we proceed and flag is_duplicate = true
                }

                // Resolve Campaign for this row
                $campaignId = $defaultCampaignId;
                $rowCampaignName = $leadData['campaign_name'] ?? null;
                if (!empty($rowCampaignName)) {
                    $camp = Campaign::firstOrCreate(
                        ['name' => $rowCampaignName, 'business_id' => $businessId],
                        ['platform' => 'facebook', 'status' => 'ACTIVE', 'type' => 'LEAD_GENERATION']
                    );
                    $campaignId = $camp->id;
                    $campaignsTracked[$camp->name] = true;
                }

                // Assignment User
                $assignedToUserId = null;
                if (is_numeric($assignmentMode) && (int) $assignmentMode > 0) {
                    $assignedToUserId = (int) $assignmentMode;
                } elseif ($assignmentMode === 'unassigned') {
                    $assignedToUserId = null;
                } // 'round_robin' stays null so LeadIngestionService auto-assigns

                // Build Requirement Notes
                $notes = "Auto-imported from Facebook / Meta Ads Lead Export (CSV).\n";
                if (!empty($leadData['campaign_name'])) {
                    $notes .= "Campaign: {$leadData['campaign_name']}\n";
                }
                if (!empty($leadData['ad_name'])) {
                    $notes .= "Ad: {$leadData['ad_name']}\n";
                }
                if (!empty($leadData['form_name'])) {
                    $notes .= "Form: {$leadData['form_name']}\n";
                }
                if (!empty($leadData['custom_fields'])) {
                    $notes .= "\n--- Custom Form Responses ---\n";
                    foreach ($leadData['custom_fields'] as $q => $a) {
                        $notes .= "{$q}: {$a}\n";
                    }
                }

                // Format raw field data
                $rawFields = [];
                $rawFields[] = ['name' => 'full_name', 'values' => [$name]];
                $rawFields[] = ['name' => 'phone_number', 'values' => [$phone]];
                if (!empty($leadData['email'])) {
                    $rawFields[] = ['name' => 'email', 'values' => [$leadData['email']]];
                }
                if (!empty($leadData['custom_fields'])) {
                    foreach ($leadData['custom_fields'] as $q => $a) {
                        $rawFields[] = ['name' => Str::slug($q, '_'), 'values' => [$a]];
                    }
                }

                // Lead created time
                $leadCreatedTime = now();
                if (!empty($leadData['created_time'])) {
                    try {
                        $leadCreatedTime = Carbon::parse($leadData['created_time']);
                    } catch (\Exception) {
                        $leadCreatedTime = now();
                    }
                }

                // Safe numeric budget parsing
                $budgetEstimate = null;
                if (!empty($leadData['budget'])) {
                    if (preg_match('/(?:[₹$€£\s]*)([0-9]+(?:,[0-9]+)*(?:\.[0-9]+)?)/', $leadData['budget'], $matches)) {
                        $numStr = str_replace(',', '', $matches[1]);
                        $val = (float) $numStr;
                        if ($val > 0 && $val < 999999999) {
                            $budgetEstimate = $val;
                        }
                    }
                }

                // Construct DTO
                $dto = new CreateLeadDTO(
                    businessId: $businessId,
                    source: 'META_ADS',
                    name: $name,
                    phone: $phone,
                    email: $leadData['email'] ?? null,
                    companyName: $leadData['company_name'] ?? null,
                    city: $leadData['city'] ?? null,
                    state: $leadData['state'] ?? 'Tamil Nadu',
                    requirementNotes: trim($notes),
                    budgetEstimate: $budgetEstimate,
                    temperature: $defaultTemperature,
                    assignedTo: $assignedToUserId,
                    partnerId: null,
                    metaLeadgenId: $metaLeadgenId ?: ('meta_csv_' . Str::random(10)),
                    metaAdId: $leadData['ad_id'] ?? null,
                    metaFormId: $leadData['form_id'] ?? null,
                    metaPageId: $leadData['page_id'] ?? null,
                    campaignId: $campaignId,
                    rawFieldData: $rawFields,
                    leadCreatedTime: $leadCreatedTime
                );

                $createdLead = $this->leadIngestionService->ingestLead($dto);

                // If round-robin was requested and no user was hard-coded, autoAssign is handled by LeadIngestionService
                $importedCount++;
                $importedLeads[] = [
                    'id' => $createdLead->id,
                    'name' => $createdLead->name,
                    'phone' => $createdLead->phone,
                    'assigned_to' => $createdLead->assignedUser?->name ?? 'Round-Robin Telecaller',
                    'campaign' => $createdLead->campaign?->name ?? 'Default Campaign',
                ];

            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = "Row {$rowNum}: " . $e->getMessage();
                Log::error("Meta CSV Lead Import Error on row {$rowNum}: " . $e->getMessage());
            }
        }

        fclose($handle);

        return [
            'success' => true,
            'total' => $totalRows,
            'imported' => $importedCount,
            'skipped' => $skippedCount,
            'errors_count' => $errorCount,
            'errors' => array_slice($errors, 0, 10),
            'imported_leads' => $importedLeads,
            'campaigns' => array_keys($campaignsTracked),
        ];
    }

    /**
     * Map CSV header row to standardized Lead fields.
     */
    protected function mapHeaders(array $headers): array
    {
        $map = [
            'id' => null,
            'name' => null,
            'first_name' => null,
            'last_name' => null,
            'phone' => null,
            'email' => null,
            'city' => null,
            'state' => null,
            'company' => null,
            'campaign_name' => null,
            'ad_id' => null,
            'ad_name' => null,
            'form_id' => null,
            'form_name' => null,
            'created_time' => null,
            'budget' => null,
            'custom' => [],
        ];

        foreach ($headers as $index => $rawHeader) {
            $h = strtolower(trim((string)$rawHeader));
            $clean = preg_replace('/[^a-z0-9_]/', '', str_replace([' ', '-'], '_', $h));

            if (in_array($clean, ['id', 'lead_id', 'leadgen_id', 'meta_leadgen_id', 'meta_id'])) {
                $map['id'] = $index;
            } elseif (in_array($clean, ['full_name', 'name', 'prospect_name', 'client_name', 'customer_name', 'lead_name'])) {
                $map['name'] = $index;
            } elseif (in_array($clean, ['first_name', 'fname'])) {
                $map['first_name'] = $index;
            } elseif (in_array($clean, ['last_name', 'lname'])) {
                $map['last_name'] = $index;
            } elseif (in_array($clean, ['phone_number', 'phone', 'phone_no', 'mobile', 'mobile_no', 'contact', 'contact_number', 'cell', 'tel'])) {
                $map['phone'] = $index;
            } elseif (in_array($clean, ['email', 'email_address', 'mail'])) {
                $map['email'] = $index;
            } elseif (in_array($clean, ['city', 'location', 'town', 'district'])) {
                $map['city'] = $index;
            } elseif (in_array($clean, ['state', 'province', 'region'])) {
                $map['state'] = $index;
            } elseif (in_array($clean, ['company_name', 'company', 'business_name', 'organization', 'org'])) {
                $map['company'] = $index;
            } elseif (in_array($clean, ['campaign_name', 'campaign', 'ad_campaign'])) {
                $map['campaign_name'] = $index;
            } elseif (in_array($clean, ['ad_id', 'meta_ad_id'])) {
                $map['ad_id'] = $index;
            } elseif (in_array($clean, ['ad_name'])) {
                $map['ad_name'] = $index;
            } elseif (in_array($clean, ['form_id', 'meta_form_id'])) {
                $map['form_id'] = $index;
            } elseif (in_array($clean, ['form_name', 'lead_form'])) {
                $map['form_name'] = $index;
            } elseif (in_array($clean, ['created_time', 'date', 'time', 'timestamp', 'submitted_at'])) {
                $map['created_time'] = $index;
            } elseif (in_array($clean, ['budget', 'estimated_budget', 'budget_estimate'])) {
                $map['budget'] = $index;
            } else {
                // Ignore Meta system columns like 'is_organic', 'platform'
                if (!in_array($clean, ['is_organic', 'platform'])) {
                    $map['custom'][$index] = trim((string)$rawHeader);
                }
            }
        }

        return $map;
    }

    /**
     * Extract normalized lead data from row based on map.
     */
    protected function extractRowData(array $row, array $map, array $headers): array
    {
        $data = [
            'meta_leadgen_id' => $map['id'] !== null ? ($row[$map['id']] ?? null) : null,
            'name' => null,
            'phone' => $map['phone'] !== null ? ($row[$map['phone']] ?? null) : null,
            'email' => $map['email'] !== null ? ($row[$map['email']] ?? null) : null,
            'city' => $map['city'] !== null ? ($row[$map['city']] ?? null) : null,
            'state' => $map['state'] !== null ? ($row[$map['state']] ?? null) : null,
            'company_name' => $map['company'] !== null ? ($row[$map['company']] ?? null) : null,
            'campaign_name' => $map['campaign_name'] !== null ? ($row[$map['campaign_name']] ?? null) : null,
            'ad_id' => $map['ad_id'] !== null ? ($row[$map['ad_id']] ?? null) : null,
            'ad_name' => $map['ad_name'] !== null ? ($row[$map['ad_name']] ?? null) : null,
            'form_id' => $map['form_id'] !== null ? ($row[$map['form_id']] ?? null) : null,
            'form_name' => $map['form_name'] !== null ? ($row[$map['form_name']] ?? null) : null,
            'created_time' => $map['created_time'] !== null ? ($row[$map['created_time']] ?? null) : null,
            'budget' => $map['budget'] !== null ? ($row[$map['budget']] ?? null) : null,
            'custom_fields' => [],
        ];

        // Resolve Full Name
        if ($map['name'] !== null && !empty($row[$map['name']])) {
            $data['name'] = trim((string)$row[$map['name']]);
        } else {
            $first = $map['first_name'] !== null ? trim((string)($row[$map['first_name']] ?? '')) : '';
            $last = $map['last_name'] !== null ? trim((string)($row[$map['last_name']] ?? '')) : '';
            $combined = trim("{$first} {$last}");
            if (!empty($combined)) {
                $data['name'] = $combined;
            }
        }

        // Custom Question Fields
        foreach ($map['custom'] as $idx => $label) {
            $val = trim((string)($row[$idx] ?? ''));
            if ($val !== '') {
                $data['custom_fields'][$label] = $val;
            }
        }

        return $data;
    }

    /**
     * Clean phone number exported by Facebook.
     * Removes Meta 'p:' prefix, extraneous characters, and normalizes.
     */
    public function cleanPhone(string $rawPhone): string
    {
        $phone = trim($rawPhone);
        // Meta prefix 'p:' or 'p:+'
        $phone = preg_replace('/^p:\+?/i', '+', $phone);
        // Remove spaces, brackets, hyphens
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // Normalize leading double plus or missing plus
        if (str_starts_with($phone, '++')) {
            $phone = '+' . ltrim($phone, '+');
        }

        return $phone;
    }

    /**
     * Detect CSV delimiter (comma, semicolon, or tab).
     */
    protected function detectDelimiter(string $line): string
    {
        $delimiters = [',', ';', "\t", '|'];
        $bestDelimiter = ',';
        $maxCount = 0;

        foreach ($delimiters as $delim) {
            $count = count(str_getcsv($line, $delim));
            if ($count > $maxCount) {
                $maxCount = $count;
                $bestDelimiter = $delim;
            }
        }

        return $bestDelimiter;
    }

    /**
     * Generate standard Meta Lead Ads CSV sample template.
     */
    public function generateSampleCsv(): string
    {
        $headers = [
            'id',
            'created_time',
            'campaign_name',
            'ad_name',
            'form_name',
            'full_name',
            'phone_number',
            'email',
            'city',
            'state',
            'company_name',
            'service_required',
            'budget',
        ];

        $rows = [
            [
                'l:102938475610',
                now()->subHours(2)->toIso8601String(),
                'DoxaOS Cloud ERP Campaign',
                'Business Automation Video Ad',
                'Facebook Instant Form - Tamil Nadu',
                'Muthu Kumar',
                'p:+919840123456',
                'muthu.kumar@example.com',
                'Chennai',
                'Tamil Nadu',
                'Kumar Logistics Pvt Ltd',
                'ERP & CRM Custom Software',
                '₹1,50,000 - ₹3,00,000',
            ],
            [
                'l:102938475611',
                now()->subHours(5)->toIso8601String(),
                'DoxaOS Cloud ERP Campaign',
                'Retail POS Solution Ad',
                'Facebook Instant Form - Tamil Nadu',
                'Divya Bharathi',
                'p:+919789012345',
                'divya.bharathi@example.com',
                'Coimbatore',
                'Tamil Nadu',
                'Kovai Fresh Hypermarket',
                'Billing Software & Inventory Control',
                '₹75,000 - ₹1,50,000',
            ],
            [
                'l:102938475612',
                now()->subDay()->toIso8601String(),
                'Website & Mobile App Campaign',
                'E-commerce Growth Ad',
                'Facebook Instant Form - Tamil Nadu',
                'Karthik Raja',
                'p:+919841298765',
                'karthik.raja@example.com',
                'Madurai',
                'Tamil Nadu',
                'Raja Exports',
                'Mobile App & Payment Gateway',
                '₹2,00,000+',
            ],
        ];

        $output = fopen('php://temp', 'r+');
        fputcsv($output, $headers);
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csvData = stream_get_contents($output);
        fclose($output);

        return $csvData;
    }

    /**
     * Direct Fetch from Meta Graph API for a given Form ID.
     */
    public function syncFromGraphApi(string $formId, ?string $pageAccessToken = null, int $limit = 50): array
    {
        $token = $pageAccessToken ?: config('services.meta.page_access_token');
        $version = config('services.meta.graph_version', 'v19.0');

        if (empty($token)) {
            return [
                'success' => false,
                'message' => 'Meta Page Access Token is not configured. Please enter your Page Access Token in Step 2.',
            ];
        }

        try {
            $url = "https://graph.facebook.com/{$version}/{$formId}/leads";
            $response = Http::timeout(25)->get($url, [
                'access_token' => $token,
                'limit' => $limit,
                'fields' => 'id,created_time,field_data,ad_id,ad_name,form_id',
            ]);

            if (!$response->successful()) {
                $err = $response->json()['error']['message'] ?? $response->body();
                return [
                    'success' => false,
                    'message' => 'Meta Graph API Error: ' . $err,
                ];
            }

            $leadsData = $response->json()['data'] ?? [];
            if (empty($leadsData)) {
                return [
                    'success' => true,
                    'imported' => 0,
                    'message' => 'No new leads found in this Meta Lead Form.',
                ];
            }

            $imported = 0;
            $skipped = 0;

            foreach ($leadsData as $leadItem) {
                $leadgenId = $leadItem['id'] ?? null;
                if (!$leadgenId) continue;

                $existing = Lead::where('meta_leadgen_id', $leadgenId)->first();
                if ($existing) {
                    $skipped++;
                    continue;
                }

                $createdTime = isset($leadItem['created_time']) ? strtotime($leadItem['created_time']) : time();
                $storedLead = $this->metaService->fetchAndStoreLead(
                    leadgenId: $leadgenId,
                    pageId: null,
                    formId: $formId,
                    adId: $leadItem['ad_id'] ?? null,
                    createdTime: $createdTime,
                    overrideData: ['field_data' => $leadItem['field_data'] ?? []]
                );

                if ($storedLead) {
                    $imported++;
                }
            }

            return [
                'success' => true,
                'imported' => $imported,
                'skipped' => $skipped,
                'total' => count($leadsData),
                'message' => "Successfully synced {$imported} new leads from Meta Graph API ({$skipped} already existed).",
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Exception during Meta API Sync: ' . $e->getMessage(),
            ];
        }
    }
}

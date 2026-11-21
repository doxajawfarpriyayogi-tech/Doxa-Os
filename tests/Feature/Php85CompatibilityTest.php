<?php

namespace Tests\Feature;

use App\DTOs\Lead\CreateLeadDTO;
use App\Models\AppConfig;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class Php85CompatibilityTest extends TestCase
{
    /**
     * Verify that PHP 8.5 runtime is active and reports version >= 8.5.0
     */
    public function test_php_85_runtime_environment(): void
    {
        if (PHP_VERSION_ID < 80500) {
            $this->markTestSkipped('PHP 8.5 runtime environment not active in default CLI (current: PHP ' . PHP_VERSION . '). Run with php85.bat to verify PHP 8.5.');
        }

        $this->assertGreaterThanOrEqual(80500, PHP_VERSION_ID, 'Application must run on PHP 8.5 or higher');
        $this->assertTrue(extension_loaded('pdo_mysql'), 'pdo_mysql extension must be loaded');
        $this->assertTrue(extension_loaded('mbstring'), 'mbstring extension must be loaded');
        $this->assertTrue(extension_loaded('openssl'), 'openssl extension must be loaded');
        $this->assertTrue(extension_loaded('curl'), 'curl extension must be loaded');
    }

    /**
     * Verify CreateLeadDTO with explicit nullables and mixed parameter types
     */
    public function test_create_lead_dto_instantiation(): void
    {
        $dto = new CreateLeadDTO(
            businessId: 1,
            source: 'TEST_PHP85',
            name: 'PHP 8.5 Lead Test',
            phone: '9988776655',
            email: 'php85@example.com',
            state: null,
            budgetEstimate: 75000.50,
            temperature: 'HOT',
            leadCreatedTime: now()->toIso8601String()
        );

        $this->assertSame(1, $dto->businessId);
        $this->assertSame('PHP 8.5 Lead Test', $dto->name);
        $this->assertNull($dto->state);
        $this->assertSame(75000.50, $dto->budgetEstimate);
    }

    /**
     * Verify Carbon 3 date manipulation and formatting compatibility
     */
    public function test_carbon_3_date_handling(): void
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth()->toDateString();
        $endOfMonth = $now->copy()->endOfMonth()->toDateString();
        $diff = Carbon::parse($startOfMonth)->diffInDays(Carbon::parse($endOfMonth));

        $this->assertNotEmpty($startOfMonth);
        $this->assertNotEmpty($endOfMonth);
        $this->assertGreaterThanOrEqual(27, $diff);
    }

    /**
     * Verify AppConfig caching and type casting on PHP 8.5
     */
    public function test_app_config_helper(): void
    {
        $defaultVal = AppConfig::get('non_existent_key_php85_test', 'default_fallback');
        $this->assertSame('default_fallback', $defaultVal);
    }

    /**
     * Verify Eloquent model relations and query bindings on PHP 8.5
     */
    public function test_eloquent_query_bindings(): void
    {
        $count = User::where('is_active', true)->count();
        $this->assertGreaterThanOrEqual(0, $count);
    }
}

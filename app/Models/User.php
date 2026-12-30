<?php

namespace App\Models;

use App\Traits\HasPermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasPermissions;

    protected $fillable = [
        'business_id',
        'name',
        'email',
        'personal_email',
        'phone',
        'password',
        'role',
        'fcm_token',
        'is_active',
        'last_login_at',
        'last_heartbeat_at',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'last_heartbeat_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(StaffProfile::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(StaffActivityLog::class);
    }

    public function assignedLeads(): HasMany
    {
        return $this->hasMany(Lead::class, 'assigned_to');
    }

    public function callLogs(): HasMany
    {
        return $this->hasMany(CallLog::class);
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(TaskWorkLog::class);
    }

    public function partner(): HasOne
    {
        return $this->hasOne(Partner::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withTimestamps();
    }

    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'user_teams')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function teamHeadAssignments(): HasMany
    {
        return $this->hasMany(TeamHeadAssignment::class);
    }

    public function salaries(): HasMany
    {
        return $this->hasMany(StaffSalary::class);
    }

    public function resignations(): HasMany
    {
        return $this->hasMany(HrResignation::class);
    }

    public function offerLetters(): HasMany
    {
        return $this->hasMany(HrOfferLetter::class);
    }

    public function internCertificates(): HasMany
    {
        return $this->hasMany(HrInternCertificate::class, 'intern_user_id');
    }

    public function systemNotifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotificationsCount(): int
    {
        return $this->systemNotifications()->where('is_read', false)->count();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'receiver_id');
    }

    public function unreadChatMessagesCount(): int
    {
        return $this->receivedMessages()->where('is_read', false)->count();
    }

    public function isStaff(): bool
    {
        if ($this->isSuperAdmin() || $this->isTeamHead()) {
            return false;
        }

        return str_ends_with((string)$this->role, '_staff')
            || $this->role === 'staff'
            || $this->hasRole('staff')
            || $this->hasRole('Staff');
    }

    public function isIntern(): bool
    {
        return $this->role === 'intern'
            || str_contains((string)$this->role, 'intern')
            || $this->hasRole('intern')
            || $this->hasRole('Intern')
            || str_contains(strtolower((string)($this->staffProfile?->designation ?? '')), 'intern');
    }

    /**
     * Determine if user has Executive Admin or Super Admin privileges to view and manage Office Feedbacks
     */
    public function canManageOfficeFeedback(): bool
    {
        return $this->isSuperAdmin() || in_array($this->role, ['super_admin', 'admin'], true) || $this->hasRole('super-admin');
    }

    /**
     * Pending office feedbacks count for Admin / Super Admin
     */
    public function pendingOfficeFeedbacksCount(): int
    {
        if (!$this->canManageOfficeFeedback()) {
            return 0;
        }

        return \App\Models\OfficeFeedback::where('status', 'pending')->count();
    }

    /**
     * Scope query to active software engineering & developer staff
     */
    public function scopeDevelopers($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereHas('teams', fn($t) => $t->where('slug', 'developer'))
                  ->orWhereHas('roles', fn($r) => $r->where('slug', 'developer-admin'))
                  ->orWhereIn('role', [
                      'backend_head', 'frontend_head', 
                      'backend_staff', 'frontend_staff', 
                      'developer'
                  ]);
            });
    }

    /**
     * Scope query to support engineers & escalation developers
     */
    public function scopeSupportEngineers($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereHas('teams', fn($t) => $t->whereIn('slug', ['support', 'developer']))
                  ->orWhereHas('roles', fn($r) => $r->whereIn('slug', ['support-admin', 'developer-admin']))
                  ->orWhereIn('role', [
                      'support_head', 'support_staff',
                      'backend_head', 'frontend_head', 
                      'backend_staff', 'frontend_staff', 
                      'developer'
                  ]);
            });
    }

    /**
     * Get the staff members and interns reporting to or managed by this user.
     * - Super Admin / Admin: All active staff and interns across all departments.
     * - Team Heads (e.g. backend_head, frontend_head, testing_head, etc.):
     *   Strictly their team's staff members and interns.
     */
    public function getAssignableStaffAndInterns()
    {
        $query = static::with('staffProfile')
            ->where('is_active', true);

        // 1. Super Admin and Executive Admin see all active staff and interns
        if ($this->isSuperAdmin() || in_array($this->role, ['super_admin', 'admin'], true)) {
            return $query->where(function ($q) {
                $q->where('role', 'like', '%_staff%')
                  ->orWhere('role', 'like', '%_head%')
                  ->orWhere('role', 'like', '%intern%')
                  ->orWhere('role', 'intern')
                  ->orWhereIn('role', ['developer', 'telecaller', 'staff']);
            })->orderBy('name')->get();
        }

        // 2. Team Heads
        if ($this->isTeamHead()) {
            $role = (string)$this->role;
            $dept = strtolower((string)($this->staffProfile?->department ?? ''));

            $headTeamIds = $this->teamHeadAssignments()->where('status', 'active')->pluck('team_id')->toArray();
            if (empty($headTeamIds)) {
                $headTeamIds = $this->teams()->pluck('teams.id')->toArray();
            }

            // Backend Head -> Backend Staff & Backend Interns
            if ($role === 'backend_head' || str_contains($dept, 'backend')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->whereIn('role', ['backend_staff', 'developer_staff'])
                      ->orWhere('role', 'like', '%backend%')
                      ->orWhere('role', 'like', '%developer%')
                      ->orWhere(function ($sub) {
                          $sub->whereIn('role', ['developer', 'staff'])
                              ->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%backend%')->orWhere('designation', 'like', '%backend%'));
                      })
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->where(function ($sub2) {
                              $sub2->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%backend%')->orWhere('designation', 'like', '%backend%'))
                                   ->orWhere('name', 'Priya')
                                   ->orWhere('name', 'Jawfar');
                          });
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Frontend Head -> Frontend Staff & Frontend Interns
            if ($role === 'frontend_head' || str_contains($dept, 'frontend')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->where('role', 'frontend_staff')
                      ->orWhere('role', 'like', '%frontend%')
                      ->orWhere(function ($sub) {
                          $sub->whereIn('role', ['developer', 'staff'])
                              ->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%frontend%')->orWhere('designation', 'like', '%frontend%'));
                      })
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->where(function ($sub2) {
                              $sub2->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%frontend%')->orWhere('designation', 'like', '%frontend%'))
                                   ->orWhere('name', 'Sathya')
                                   ->orWhere('name', 'Rinosa Shafrin');
                          });
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Testing / QA Head -> Testing Staff & QA/Testing Interns
            if ($role === 'testing_head' || str_contains($dept, 'test') || str_contains($dept, 'qa') || str_contains($dept, 'quality')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->where('role', 'testing_staff')
                      ->orWhere('role', 'like', '%test%')
                      ->orWhere(function ($sub) {
                          $sub->whereIn('role', ['developer', 'staff'])
                              ->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%test%')->orWhere('department', 'like', '%qa%')->orWhere('designation', 'like', '%test%')->orWhere('designation', 'like', '%qa%'));
                      })
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%test%')->orWhere('department', 'like', '%qa%')->orWhere('designation', 'like', '%test%')->orWhere('designation', 'like', '%qa%'));
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Digital Marketing Head -> Marketing Staff & Marketing Interns
            if ($role === 'digital_marketing_head' || str_contains($dept, 'market')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->where('role', 'digital_marketing_staff')
                      ->orWhere('role', 'like', '%market%')
                      ->orWhere(function ($sub) {
                          $sub->where('role', 'staff')
                              ->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%marketing%'));
                      })
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->where(function($sub2) {
                              $sub2->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%marketing%'))
                                   ->orWhereHas('teams', fn($t) => $t->where('name', 'like', '%marketing%')->orWhere('slug', 'like', '%marketing%'))
                                   ->orWhere('email', 'like', '%.mkt.%')
                                   ->orWhere('email', 'like', '%market%');
                          });
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Telecalling Head -> Telecalling Staff & Telecalling Interns
            if ($role === 'telecalling_head' || str_contains($dept, 'telecall') || str_contains($dept, 'crm')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->whereIn('role', ['telecalling_staff', 'telecaller'])
                      ->orWhere('role', 'like', '%tele%')
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%tele%')->orWhere('department', 'like', '%crm%')->orWhere('designation', 'like', '%tele%'));
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Accounts Head -> Accounts Staff & Accounts Interns
            if ($role === 'accounts_head' || str_contains($dept, 'account') || str_contains($dept, 'finance')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->whereIn('role', ['accounts_staff', 'accountant'])
                      ->orWhere('role', 'like', '%account%')
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%account%')->orWhere('department', 'like', '%finance%'));
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Sales Head -> Sales Staff & Sales Interns
            if ($role === 'sales_head' || str_contains($dept, 'sales')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->whereIn('role', ['sales_staff', 'product_sales_staff'])
                      ->orWhere('role', 'like', '%sales%')
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')
                                 ->orWhere('role', 'like', '%intern%');
                          })->where(function ($sq2) {
                              $sq2->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%sales%')->orWhere('designation', 'like', '%sales%'))
                                  ->orWhereHas('teams', fn($t) => $t->where('name', 'like', '%sales%')->orWhere('slug', 'like', '%sales%'));
                          });
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    } else {
                        $q->orWhereHas('teams', fn($t) => $t->where('name', 'like', '%sales%')->orWhere('slug', 'like', '%sales%'));
                    }
                })->orderBy('name')->get();
            }

            // Support Head -> Support Staff & Support Interns
            if ($role === 'support_head' || str_contains($dept, 'support')) {
                return $query->where(function ($q) use ($headTeamIds) {
                    $q->where('role', 'support_staff')
                      ->orWhere('role', 'like', '%support%')
                      ->orWhere(function ($sub) {
                          $sub->where(function ($sq) {
                              $sq->where('role', 'intern')->orWhere('role', 'like', '%intern%');
                          })->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%support%'));
                      });
                    if (!empty($headTeamIds)) {
                        $q->orWhereHas('teams', fn($t) => $t->whereIn('teams.id', $headTeamIds));
                    }
                })->orderBy('name')->get();
            }

            // Generic Head fallback: team and/or department matching
            $teamIds = $headTeamIds;
            $origDept = $this->staffProfile?->department;

            return $query->where(function ($q) use ($teamIds, $origDept) {
                $q->where(function ($sub) {
                    $sub->where('role', 'like', '%_staff%')
                        ->orWhere('role', 'staff')
                        ->orWhere('role', 'like', '%intern%')
                        ->orWhere('role', 'intern')
                        ->orWhereIn('role', ['developer', 'telecaller']);
                });
                if (!empty($teamIds)) {
                    $q->where(function ($tq) use ($teamIds, $origDept) {
                        $tq->whereHas('teams', fn($tt) => $tt->whereIn('teams.id', $teamIds));
                        if ($origDept) {
                            $tq->orWhereHas('staffProfile', fn($sp) => $sp->where('department', $origDept));
                        }
                    });
                } elseif ($origDept) {
                    $q->whereHas('staffProfile', fn($sp) => $sp->where('department', $origDept));
                }
            })->orderBy('name')->get();
        }

        // 3. Staff Member -> Interns in their department/team
        if ($this->isStaff()) {
            $dept = strtolower((string)($this->staffProfile?->department ?? ''));
            $role = (string)$this->role;
            if (str_contains($role, 'backend') || str_contains($dept, 'backend')) {
                return $query->where('role', 'intern')
                    ->where(function ($sub) {
                        $sub->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%backend%')->orWhere('designation', 'like', '%backend%'))
                            ->orWhere('name', 'Priya')
                            ->orWhere('name', 'Jawfar');
                    })->orderBy('name')->get();
            }
            if (str_contains($role, 'frontend') || str_contains($dept, 'frontend')) {
                return $query->where('role', 'intern')
                    ->where(function ($sub) {
                        $sub->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%frontend%')->orWhere('designation', 'like', '%frontend%'))
                            ->orWhere('name', 'Sathya')
                            ->orWhere('name', 'Rinosa Shafrin');
                    })->orderBy('name')->get();
            }
            if (str_contains($role, 'testing') || str_contains($dept, 'test') || str_contains($dept, 'qa')) {
                return $query->where('role', 'intern')
                    ->whereHas('staffProfile', fn($sp) => $sp->where('department', 'like', '%test%')->orWhere('department', 'like', '%qa%')->orWhere('designation', 'like', '%test%')->orWhere('designation', 'like', '%qa%'))
                    ->orderBy('name')->get();
            }
        }

        return collect();
    }

    /**
     * Resolve the assigned Team Head / Manager / Mentor for this user.
     * Maps staff and interns to their respective department head (e.g., Santhosh for Frontend, Selva for Backend).
     */
    public function getReportingHead(): ?User
    {
        // 1. Super Admin / Owner has no reporting head
        if ($this->id === 1 || ($this->role === 'super_admin' && $this->email === 'owner@doxaos.local')) {
            return null;
        }

        $role = (string)$this->role;
        $dept = strtolower((string)($this->staffProfile?->department ?? ''));
        $desig = strtolower((string)($this->staffProfile?->designation ?? ''));

        // 2. Department Heads & Admins report to Super Admin (Doxa Owner)
        if (str_ends_with($role, '_head') || in_array($role, ['admin', 'super_admin'])) {
            $owner = self::with('staffProfile')->where('id', 1)->first() ?? self::with('staffProfile')->where('role', 'super_admin')->first();
            if ($owner && $owner->id !== $this->id) {
                return $owner;
            }
        }

        // 3. Frontend Development (Staff & Interns) -> Santhosh (frontend_head)
        if (str_contains($role, 'frontend') || str_contains($dept, 'frontend') || str_contains($desig, 'frontend')) {
            $head = self::with('staffProfile')->where('role', 'frontend_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 4. Backend Development (Staff & Interns) -> Selva kumar (backend_head)
        if (str_contains($role, 'backend') || str_contains($dept, 'backend') || str_contains($desig, 'backend')) {
            $head = self::with('staffProfile')->where('role', 'backend_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 5. QA / Testing (Staff & Interns) -> Sathya (testing_head)
        if (str_contains($role, 'test') || str_contains($dept, 'test') || str_contains($dept, 'qa') || str_contains($dept, 'quality') || str_contains($desig, 'test') || str_contains($desig, 'qa')) {
            $head = self::with('staffProfile')->where('role', 'testing_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 6. Digital Marketing (Staff & Interns) -> Saranya (digital_marketing_head)
        if (str_contains($role, 'market') || str_contains($dept, 'market') || str_contains($desig, 'marketing') || str_contains($desig, 'seo') || str_contains($desig, 'ads')) {
            $head = self::with('staffProfile')->where('role', 'digital_marketing_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 7. Telecalling / CRM (Staff & Interns) -> Yogeshwari (telecalling_head)
        if (str_contains($role, 'telecall') || str_contains($dept, 'tele') || str_contains($dept, 'crm') || str_contains($desig, 'tele') || str_contains($desig, 'caller')) {
            $head = self::with('staffProfile')->where('role', 'telecalling_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 8. Accounts & Finance (Staff & Interns) -> Santhiya (accounts_head)
        if (str_contains($role, 'account') || str_contains($dept, 'account') || str_contains($dept, 'finance') || str_contains($desig, 'account') || str_contains($desig, 'finance') || str_contains($desig, 'tax') || str_contains($desig, 'audit') || str_contains($desig, 'billing')) {
            $head = self::with('staffProfile')->where('role', 'accounts_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 9. Product Sales (Staff & Interns) -> Manoj Sales Head (sales_head)
        if (str_contains($role, 'sales') || (str_contains($dept, 'sales') && !str_contains($dept, 'crm')) || str_contains($desig, 'sales')) {
            $head = self::with('staffProfile')->where('role', 'sales_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 10. Customer Support (Staff & Interns) -> Karthik (support_head)
        if (str_contains($role, 'support') || str_contains($dept, 'support') || str_contains($desig, 'support') || str_contains($desig, 'helpdesk')) {
            $head = self::with('staffProfile')->where('role', 'support_head')->first();
            if ($head && $head->id !== $this->id) {
                return $head;
            }
        }

        // 11. Fallback: team_head_assignments for user's primary team
        $primaryTeam = $this->teams()->first();
        if ($primaryTeam) {
            $headAssignment = \Illuminate\Support\Facades\DB::table('team_head_assignments')
                ->where('team_id', $primaryTeam->id)
                ->where('status', 'active')
                ->where('user_id', '!=', $this->id)
                ->first();
            if ($headAssignment) {
                $head = self::with('staffProfile')->find($headAssignment->user_id);
                if ($head) {
                    return $head;
                }
            }
        }

        // 12. Final fallback: Super Admin (Doxa Owner)
        $owner = self::with('staffProfile')->where('id', 1)->first() ?? self::with('staffProfile')->where('role', 'super_admin')->first();
        return ($owner && $owner->id !== $this->id) ? $owner : null;
    }

    /**
     * Friendly role display name for select dropdowns & badges
     */
    public function getRoleDisplayNameAttribute(): string
    {
        return match($this->role) {
            'super_admin'            => 'Super Admin',
            'admin'                  => 'Administrator',
            'backend_head'           => 'Backend Head',
            'frontend_head'          => 'Frontend Head',
            'testing_head'           => 'QA / Testing Head',
            'backend_staff'          => 'Backend Developer',
            'frontend_staff'         => 'Frontend Developer',
            'testing_staff'          => 'QA Tester',
            'telecalling_head'       => 'Telecalling Head',
            'telecalling_staff'      => 'Telecaller',
            'accounts_head'          => 'Accounts Head',
            'accounts_staff'         => 'Accounts Staff',
            'digital_marketing_head' => 'Marketing Head',
            'digital_marketing_staff'=> 'Marketing Staff',
            'sales_head'             => 'Sales Head',
            'sales_staff'            => 'Sales Staff',
            'support_head'           => 'Support Head',
            'support_staff'          => 'Support Engineer',
            'intern'                 => 'Developer Intern',
            default                  => ucwords(str_replace('_', ' ', (string)($this->role ?? 'Staff'))),
        };
    }
}

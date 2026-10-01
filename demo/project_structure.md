# 📁 comeback2 — Project File Structure (Actual Scan)

```
comeback2/
│
├── app/
│   ├── Console/
│   ├── Contracts/
│   ├── DTOs/
│   ├── Events/
│   │   ├── PushNotificationRequested.php
│   │   └── TemplatedEmailQueued.php
│   ├── Exceptions/
│   ├── Helpers/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   ├── MediaController.php
│   │   │   ├── Admin/
│   │   │   │   ├── AccountController.php
│   │   │   │   ├── ActivityController.php
│   │   │   │   ├── AdminAuthController.php
│   │   │   │   ├── AreaController.php
│   │   │   │   ├── AssetController.php
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── BackupLogController.php
│   │   │   │   ├── BankAccountController.php
│   │   │   │   ├── BaseAdminModuleController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── CityController.php
│   │   │   │   ├── CountryController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── DeviceController.php
│   │   │   │   ├── EmailLogController.php
│   │   │   │   ├── EmailTemplateController.php
│   │   │   │   ├── FeatureFlagController.php
│   │   │   │   ├── LocationSyncHistoryController.php
│   │   │   │   ├── NotificationController.php
│   │   │   │   ├── NotificationTemplateController.php
│   │   │   │   ├── PlaceholderController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── SearchController.php
│   │   │   │   ├── SettingController.php
│   │   │   │   ├── StateController.php
│   │   │   │   ├── SystemControlController.php
│   │   │   │   ├── SystemSettingController.php
│   │   │   │   ├── TrashController.php
│   │   │   │   ├── UserController.php
│   │   │   │   └── UserNotificationController.php
│   │   │   ├── Api/
│   │   │   │   ├── ActivityController.php
│   │   │   │   ├── AdminTrashController.php
│   │   │   │   ├── AssetController.php
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── BackupLogController.php
│   │   │   │   ├── BankAccountController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── DeviceController.php
│   │   │   │   ├── EmailLogController.php
│   │   │   │   ├── EmailTemplateController.php
│   │   │   │   ├── FeatureFlagController.php
│   │   │   │   ├── LocationController.php
│   │   │   │   ├── NotificationController.php
│   │   │   │   ├── NotificationTemplateController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── SystemControlController.php
│   │   │   │   └── SystemSettingController.php
│   │   │   └── Site/
│   │   ├── Middleware/
│   │   │   ├── AuditTrailMiddleware.php
│   │   │   ├── EnsureAdminAuthenticated.php
│   │   │   ├── EnsureCustomerAuthenticated.php
│   │   │   ├── EnsureUserRole.php
│   │   │   ├── EnsureWebUserRole.php
│   │   │   ├── FeatureFlagMiddleware.php
│   │   │   ├── ForceJsonResponse.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   ├── SystemControlMiddleware.php
│   │   │   ├── TrackUserActivityMiddleware.php
│   │   │   └── ZeroTrustMiddleware.php
│   │   └── Requests/
│   │       ├── Admin/
│   │       ├── Auth/
│   │       ├── BankAccount/
│   │       ├── Category/
│   │       ├── Location/
│   │       ├── Profile/
│   │       └── System/
│   ├── Jobs/
│   │   ├── FanOutGeneralLeadJob.php
│   │   ├── LogUserActivityJob.php
│   │   ├── ProcessActivityBatchJob.php
│   │   ├── ProcessCommissionSplitJob.php
│   │   ├── ProcessLocationSyncJob.php
│   │   ├── ProcessPayoutJob.php
│   │   ├── ProcessReferralCommissionJob.php
│   │   ├── SendPushNotificationJob.php
│   │   ├── SendTemplatedEmailJob.php
│   │   └── WhatsAppNotifyJob.php
│   ├── Listeners/
│   │   ├── DispatchPushNotification.php
│   │   ├── DispatchTemplatedEmail.php
│   │   └── LogAdPaymentSucceeded.php
│   ├── Models/
│   │   ├── Area.php
│   │   ├── BackupLog.php
│   │   ├── Category.php
│   │   ├── City.php
│   │   ├── Country.php
│   │   ├── EmailLog.php
│   │   ├── EmailTemplate.php
│   │   ├── FeatureFlag.php
│   │   ├── Notification.php
│   │   ├── NotificationTemplate.php
│   │   ├── Setting.php
│   │   ├── State.php
│   │   ├── SystemControl.php
│   │   ├── SystemSetting.php
│   │   ├── User.php
│   │   ├── UserActivityLog.php
│   │   ├── UserBankAccount.php
│   │   ├── UserDevice.php
│   │   ├── UserNotification.php
│   │   └── UserProfile.php
│   ├── Observers/
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Repositories/
│   │   ├── ActivityLogRepository.php
│   │   ├── BackupLogRepository.php
│   │   ├── BankAccountRepository.php
│   │   ├── CategoryRepository.php
│   │   ├── DeviceRepository.php
│   │   ├── EmailLogRepository.php
│   │   ├── EmailTemplateRepository.php
│   │   ├── FeatureFlagRepository.php
│   │   ├── LocationRepository.php
│   │   ├── NotificationRepository.php
│   │   ├── NotificationTemplateRepository.php
│   │   ├── SystemControlRepository.php
│   │   ├── SystemSettingRepository.php
│   │   ├── UserNotificationRepository.php
│   │   ├── UserProfileRepository.php
│   │   └── UserRepository.php
│   ├── Services/
│   │   ├── ActivityService.php
│   │   ├── AuthService.php
│   │   ├── BankAccountService.php
│   │   ├── CategoryService.php
│   │   ├── DeviceService.php
│   │   ├── LocationService.php
│   │   ├── LocationSyncService.php
│   │   ├── MediaService.php
│   │   ├── OtpService.php
│   │   ├── ProfileService.php
│   │   ├── Admin/
│   │   │   ├── AdminAssetService.php
│   │   │   ├── AdminCrudService.php
│   │   │   ├── AdminMutationDispatcher.php
│   │   │   ├── ListQueryService.php
│   │   │   └── TrashRestoreService.php
│   │   └── System/
│   │       ├── BackupService.php
│   │       ├── EmailService.php
│   │       ├── FeatureFlagService.php
│   │       ├── NotificationService.php
│   │       ├── NotificationTemplateService.php
│   │       └── SystemControlService.php
│   ├── Support/
│   └── Traits/
│
├── bootstrap/
│
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── colonial.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
│
├── database/
│   ├── database.sqlite
│   ├── factories/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_07_21_174838_create_user_profiles_table.php
│   │   ├── 2026_07_22_062403_create_personal_access_tokens_table.php
│   │   ├── 2026_07_22_115741_create_categories_table.php
│   │   ├── 2026_07_22_125533_create_countries_table.php
│   │   ├── 2026_07_22_125612_create_states_table.php
│   │   ├── 2026_07_22_125650_create_cities_table.php
│   │   ├── 2026_07_22_130452_create_areas_table.php
│   │   ├── 2026_07_22_130841_add_location_fks_to_user_profiles_table.php
│   │   ├── 2026_07_22_172529_create_location_sync_histories_table.php
│   │   ├── 2026_07_22_173000_enhance_location_sync_and_unique_keys.php
│   │   ├── 2026_07_22_180000_drop_string_location_columns_from_user_profiles.php
│   │   ├── 2026_07_22_184301_create_user_activity_logs_table.php
│   │   ├── 2026_07_22_184415_create_user_bank_accounts_table.php
│   │   ├── 2026_07_22_184450_create_user_devices_table.php
│   │   ├── 2026_07_23_063128_widen_encrypted_bank_account_columns.php
│   │   ├── 2026_07_24_180114_create_system_settings_table.php
│   │   ├── 2026_07_24_200701_create_notifications_table.php
│   │   ├── 2026_07_24_200740_create_user_notifications_table.php
│   │   ├── 2026_07_24_200822_create_email_logs_table.php
│   │   ├── 2026_07_24_200838_create_email_templates_table.php
│   │   ├── 2026_07_25_063146_create_backup_logs_table.php
│   │   ├── 2026_07_25_063233_create_system_controls_table.php
│   │   ├── 2026_07_25_063339_create_feature_flags_table.php
│   │   ├── 2026_07_25_130000_expand_system_controls_and_feature_flags_tables.php
│   │   ├── 2026_07_26_190100_create_notification_templates_table.php
│   │   └── 2026_08_13_000000_create_settings_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
│
├── public/
│   ├── index.php
│   ├── .htaccess
│   ├── robots.txt
│   ├── favicon.ico
│   ├── assets/
│   ├── build/
│   ├── css/
│   ├── js/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── placeholder.blade.php
│       │   ├── access/
│       │   │   ├── auth/
│       │   │   └── partials/
│       │   ├── attributes/
│       │   ├── banners/
│       │   ├── brands/
│       │   ├── categories/
│       │   │   ├── categoryCreate.blade.php
│       │   │   ├── categoryIndex.blade.php
│       │   │   ├── categoryTrash.blade.php
│       │   │   ├── categoryUpdate.blade.php
│       │   │   └── categoryView.blade.php
│       │   ├── coupons/
│       │   ├── customers/
│       │   │   └── customerIndex.blade.php
│       │   ├── orders/
│       │   ├── partials/
│       │   │   ├── alert.blade.php
│       │   │   ├── crud-form.blade.php
│       │   │   ├── crud-grid.blade.php
│       │   │   ├── crud-index.blade.php
│       │   │   ├── crud-view.blade.php
│       │   │   ├── footer.blade.php
│       │   │   ├── form-field.blade.php
│       │   │   ├── gold-divider.blade.php
│       │   │   ├── header.blade.php
│       │   │   ├── import-export-modals.blade.php
│       │   │   ├── layout.blade.php
│       │   │   ├── modal-confirm.blade.php
│       │   │   ├── modal-upload.blade.php
│       │   │   ├── ornate-border.blade.php
│       │   │   ├── pagination.blade.php
│       │   │   ├── sidebar.blade.php
│       │   │   └── table-cell.blade.php
│       │   ├── permissions/
│       │   ├── products/
│       │   ├── profile/
│       │   ├── reports/
│       │   ├── reviews/
│       │   ├── roles/
│       │   ├── settings/
│       │   │   └── settingIndex.blade.php
│       │   └── users/
│       │       ├── userCreate.blade.php
│       │       ├── userIndex.blade.php
│       │       └── userUpdate.blade.php
│       ├── components/
│       │   ├── cart-mini.blade.php
│       │   └── product-card.blade.php
│       ├── errors/
│       │   └── 404.blade.php
│       └── site/
│           ├── home.blade.php
│           ├── placeholder.blade.php
│           ├── access/
│           │   ├── auth/
│           │   │   ├── forgotPassword.blade.php
│           │   │   ├── login.blade.php
│           │   │   ├── register.blade.php
│           │   │   ├── resetPassword.blade.php
│           │   │   └── verifyOtp.blade.php
│           │   └── partials/
│           │       ├── body.blade.php
│           │       ├── footer.blade.php
│           │       ├── header.blade.php
│           │       ├── layout.blade.php
│           │       └── sidebar.blade.php
│           ├── account/
│           │   ├── accountIndex.blade.php
│           │   ├── orderIndex.blade.php
│           │   ├── orderView.blade.php
│           │   └── wishlistIndex.blade.php
│           ├── cart/
│           │   └── cartIndex.blade.php
│           ├── checkout/
│           │   ├── checkoutIndex.blade.php
│           │   ├── orderSuccess.blade.php
│           │   └── paymentIndex.blade.php
│           ├── pages/
│           │   ├── about.blade.php
│           │   ├── contactIndex.blade.php
│           │   ├── gourmetAtHome.blade.php
│           │   ├── offers.blade.php
│           │   ├── privacyPolicy.blade.php
│           │   ├── returnPolicy.blade.php
│           │   ├── shippingPolicy.blade.php
│           │   └── terms.blade.php
│           ├── partials/
│           │   ├── alert.blade.php
│           │   ├── banner.blade.php
│           │   ├── crest.blade.php
│           │   ├── footer.blade.php
│           │   ├── gold-divider.blade.php
│           │   ├── header.blade.php
│           │   ├── layout.blade.php
│           │   ├── nav-drawer.blade.php
│           │   └── navigation.blade.php
│           ├── product/
│           │   └── productView.blade.php
│           ├── search/
│           │   └── searchIndex.blade.php
│           └── shop/
│               ├── categoryView.blade.php
│               └── shopIndex.blade.php
│
├── routes/
│   ├── admin.php
│   ├── api.php
│   ├── console.php
│   └── web.php
│
├── scripts/
│   ├── capture-aged-dashboard.mjs
│   ├── capture-categories.mjs
│   ├── capture-dashboard.mjs
│   ├── capture-products.mjs
│   ├── capture-scrollbar.mjs
│   ├── capture-sidebar-states.mjs
│   └── punch-plaque-bg.php
│
├── storage/
│   ├── app/
│   │   ├── private/
│   │   └── public/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   └── views/  ← compiled blade cache
│   └── logs/
│       └── laravel.log
│
├── tests/
│   ├── Feature/
│   │   └── ExampleTest.php
│   ├── Unit/
│   │   └── ExampleTest.php
│   └── TestCase.php
│
├── .env
├── .env.example
├── .htaccess
├── .gitignore
├── .gitattributes
├── .editorconfig
├── .cursorrules
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── vite.config.js
├── phpunit.xml
├── README.md
├── index.php
├── diff.txt
├── extract.py
├── routes.txt
└── grid_response.html
```

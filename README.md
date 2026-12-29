# Filament User Profile

[![Latest Version on Packagist](https://img.shields.io/packagist/v/majid-shafik/filament-user-profile.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-user-profile)
[![Total Downloads](https://img.shields.io/packagist/dt/majid-shafik/filament-user-profile.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-user-profile)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

A zero-assumption, extensible **9/3 User Profile** plugin for **Filament 4 & 5** (Laravel 12 & 13) by **Majid Shafik** — supporting **Arabic & English**, **RTL & LTR**, avatar upload, account status card, automatic **Filament Password Policy** & collapsible **2FA/MFA** integration, and custom fields, info tabs, and extra sections.

> **Read this guide in Arabic:** [README.ar.md](README.ar.md)

![Filament User Profile](https://raw.githubusercontent.com/Majid-Shafik/filament-user-profile/main/art/banner.png)

---

## Key Features

- **Enterprise 9/3 Grid Layout**: Wide main column (`9`) for profile details, security, 2FA, and tabs; compact sidebar (`3`) for circular avatar upload and account status/verification card.
- **Zero-Assumption Auto-Detection**:
  - **2FA / MFA**: Automatically renders inside a collapsible section when `Filament::hasMultiFactorAuthentication()` is enabled, and hides completely if not configured.
  - **Password Policy Integration**: Automatically uses `MajidShafik\FilamentPasswordPolicy\Forms\Components\PasswordInput` and `PasswordPolicy::changePassword()` when `majid-shafik/filament-password-policy` is installed — otherwise falls back to Filament's native password fields.
  - **Optional Columns**: Automatically checks whether `phone`, `profile_photo_path`, `is_active`, and `created_at` exist on the `users` table before rendering them.
- **Fully Extensible Hooks**:
  - `->extraProfileFields(fn ($user) => [...])` — Add custom fields (e.g., employee ID, MIS number) into the Basic Info card.
  - `->infoTabs(fn ($user) => [...])` — Add a clean tabbed Permissions & Scope section (e.g., Roles, Branches, Units, or Colleges/Departments). Hidden automatically when empty.
  - `->extraSections(fn ($user) => [...])` — Append custom sections or Livewire widgets (e.g., last 10 login sessions).
  - `->extraSidebarSections(fn ($user) => [...])` — Append custom cards to the 3-column sidebar.
- **Full RTL & LTR Parity**: Built-in Arabic and English translations.

---

## Installation

```bash
composer require majid-shafik/filament-user-profile
```

Optionally publish the configuration file:

```bash
php artisan vendor:publish --tag="filament-user-profile-config"
```

---

## Usage

Register `UserProfilePlugin` in your `PanelProvider` (e.g. `app/Providers/Filament/AdminPanelProvider.php`):

```php
use MajidShafik\FilamentUserProfile\UserProfilePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->plugin(
            UserProfilePlugin::make()
        );
}
```

That's it! It automatically registers `UserProfilePage` with `isSimple: false`.

---

## Extending for Any System

```php
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Livewire;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use MajidShafik\FilamentUserProfile\UserProfilePlugin;

UserProfilePlugin::make()
    ->loadRelations(['roles.manageableRoles', 'branch', 'branches', 'unit', 'units'])
    ->phoneField(true, rules: ['regex:/^7\d{8}$/'])
    ->extraProfileFields(fn ($user) => [
        TextInput::make('mis_user_no')
            ->label('MIS ID')
            ->disabled()
            ->dehydrated(false),
    ])
    ->infoTabs(fn ($user) => [
        Tab::make('Roles & Permissions')
            ->schema([
                TextEntry::make('roles.label')->badge(),
            ]),
        Tab::make('Branches')
            ->schema([
                TextEntry::make('branches.name')->badge(),
            ]),
    ])
    ->extraSections(fn ($user) => [
        Section::make('Recent Logins')
            ->collapsible()
            ->collapsed()
            ->schema([
                Livewire::make(\App\Livewire\RecentLoginsTable::class),
            ]),
    ]);
```

---

## Toggling Built-In Features

```php
UserProfilePlugin::make()
    ->avatar(false)              // Hide avatar card
    ->phoneField(false)          // Hide phone input
    ->accountStatus(false)       // Hide account status card
    ->passwordSection(false)     // Hide password section
    ->twoFactorSection(false);   // Hide 2FA section
```

---

## Testing

```bash
composer test
```

## License

MIT — Designed by **MajidSoft** ([Majid Shafik](https://github.com/Majid-Shafik)).

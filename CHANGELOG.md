# Changelog

All notable changes to `filament-user-profile` will be documented in this file.

## 1.0.0 - 2026-12-29

### Added
- Initial release of `majid-shafik/filament-user-profile`.
- Responsive 9/3 `UserProfilePage` layout with circular avatar card and account status/verification card.
- Automatic integration with `majid-shafik/filament-password-policy` when installed.
- Collapsible `2FA / MFA` section automatically shown when MFA is enabled on the Filament panel.
- Zero-assumption column checks for `phone`, `profile_photo_path`, `is_active`, and `created_at`.
- Extensible plugin hooks: `extraProfileFields()`, `infoTabs()`, `extraSections()`, `extraSidebarSections()`, and `loadRelations()`.
- Full English & Arabic translations (`en`, `ar`).

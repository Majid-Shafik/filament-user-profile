<?php

namespace MajidShafik\FilamentUserProfile\Pages;

use Filament\Auth\MultiFactor\Contracts\MultiFactorAuthenticationProvider;
use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema as DbSchema;
use MajidShafik\FilamentPasswordPolicy\Facades\PasswordPolicy;
use MajidShafik\FilamentPasswordPolicy\Forms\Components\PasswordInput;
use MajidShafik\FilamentUserProfile\UserProfilePlugin;
use SensitiveParameter;

class UserProfilePage extends BaseEditProfile
{
    public function mount(): void
    {
        $user = $this->getUser();
        $plugin = $this->resolvePlugin();

        if ($plugin !== null && $plugin->getRelationsToLoad() !== []) {
            $relations = array_values(array_filter(
                $plugin->getRelationsToLoad(),
                fn (string $relation): bool => method_exists($user, explode('.', $relation)[0])
            ));

            if ($relations !== []) {
                $user->loadMissing($relations);
            }
        }

        parent::mount();
    }

    public function form(Schema $schema): Schema
    {
        $user = $this->getUser();
        $plugin = $this->resolvePlugin();

        $basicFields = [
            TextInput::make('name')
                ->label(__('filament-user-profile::user-profile.fields.name'))
                ->disabled()
                ->dehydrated(false)
                ->prefixIcon(Heroicon::OutlinedUser)
                ->helperText(__('filament-user-profile::user-profile.fields.name_help')),
            TextInput::make('email')
                ->label(__('filament-user-profile::user-profile.fields.email'))
                ->disabled()
                ->dehydrated(false)
                ->prefixIcon(Heroicon::OutlinedEnvelope)
                ->helperText(__('filament-user-profile::user-profile.fields.email_help')),
        ];

        $phoneColumn = $plugin?->getPhoneColumn() ?? (string) config('filament-user-profile.phone.column', 'phone');
        $phoneEnabled = $plugin ? $plugin->isPhoneEnabled($user) : (bool) config('filament-user-profile.phone.enabled', true);

        if ($phoneEnabled && $this->userHasColumn($user, $phoneColumn)) {
            $phoneInput = TextInput::make($phoneColumn)
                ->label(__('filament-user-profile::user-profile.fields.phone'))
                ->tel()
                ->nullable()
                ->prefixIcon(Heroicon::OutlinedPhone)
                ->placeholder(__('filament-user-profile::user-profile.fields.phone_placeholder'))
                ->helperText(__('filament-user-profile::user-profile.fields.phone_help'));

            $phoneRules = $plugin?->getPhoneRules() ?? [];
            if ($phoneRules !== []) {
                $phoneInput->rules($phoneRules);
            }

            $basicFields[] = $phoneInput;
        }

        if ($plugin !== null) {
            foreach ($plugin->resolveExtraProfileFields($user) as $field) {
                $basicFields[] = $field;
            }
        }

        $mainSections = [
            Section::make(__('filament-user-profile::user-profile.sections.basic_info'))
                ->description(__('filament-user-profile::user-profile.sections.basic_info_description'))
                ->icon(Heroicon::OutlinedUser)
                ->columns(2)
                ->schema($basicFields),
        ];

        $passwordEnabled = $plugin ? $plugin->isPasswordSectionEnabled($user) : (bool) config('filament-user-profile.password_section.enabled', true);
        if ($passwordEnabled) {
            $passwordCollapsed = $plugin ? $plugin->isPasswordSectionCollapsed() : (bool) config('filament-user-profile.password_section.collapsed', true);

            $mainSections[] = Section::make(__('filament-user-profile::user-profile.sections.security'))
                ->description(__('filament-user-profile::user-profile.sections.security_description'))
                ->icon(Heroicon::OutlinedLockClosed)
                ->collapsible()
                ->collapsed($passwordCollapsed)
                ->schema($this->buildPasswordFields($user));
        }

        $twoFactorEnabled = $plugin ? $plugin->isTwoFactorSectionEnabled($user) : (bool) config('filament-user-profile.two_factor_section.enabled', true);
        if ($twoFactorEnabled && ($twoFactorComponent = $this->getMultiFactorAuthenticationContentComponent())) {
            $mainSections[] = $twoFactorComponent;
        }

        $infoTabs = $plugin ? $plugin->resolveInfoTabs($user) : [];
        if ($infoTabs !== []) {
            $mainSections[] = Section::make($plugin?->getInfoTabsHeading() ?? __('filament-user-profile::user-profile.sections.permissions_scope'))
                ->description($plugin?->getInfoTabsDescription() ?? __('filament-user-profile::user-profile.sections.permissions_scope_description'))
                ->icon(Heroicon::OutlinedShieldCheck)
                ->schema([
                    Tabs::make('user_profile_info_tabs')
                        ->tabs($infoTabs),
                ]);
        }

        if ($plugin !== null) {
            foreach ($plugin->resolveExtraSections($user) as $section) {
                $mainSections[] = $section;
            }
        }

        $sidebarSections = [];

        $avatarColumn = $plugin?->getAvatarColumn() ?? (string) config('filament-user-profile.avatar.column', 'profile_photo_path');
        $avatarEnabled = $plugin ? $plugin->isAvatarEnabled($user) : (bool) config('filament-user-profile.avatar.enabled', true);

        if ($avatarEnabled && $this->userHasColumn($user, $avatarColumn)) {
            $upload = FileUpload::make($avatarColumn)
                ->hiddenLabel()
                ->avatar()
                ->image()
                ->directory($plugin?->getAvatarDirectory() ?? (string) config('filament-user-profile.avatar.directory', 'uploads/users_profile_photos'))
                ->disk($plugin?->getAvatarDisk() ?? (string) config('filament-user-profile.avatar.disk', 'public'))
                ->maxSize($plugin?->getAvatarMaxSizeKb() ?? (int) config('filament-user-profile.avatar.max_size_kb', 2048))
                ->alignCenter()
                ->helperText(__('filament-user-profile::user-profile.fields.avatar_help'));

            if ($plugin?->isAvatarImageEditorEnabled() ?? (bool) config('filament-user-profile.avatar.image_editor', true)) {
                $upload->imageEditor();
            }

            $sidebarSections[] = Section::make(__('filament-user-profile::user-profile.sections.avatar'))
                ->icon(Heroicon::OutlinedUserCircle)
                ->schema([$upload]);
        }

        $statusColumn = $plugin?->getAccountStatusColumn() ?? (string) config('filament-user-profile.account_status.column', 'is_active');
        $statusEnabled = $plugin ? $plugin->isAccountStatusEnabled($user) : (bool) config('filament-user-profile.account_status.enabled', true);

        if ($statusEnabled) {
            $statusEntries = [];

            if ($this->userHasColumn($user, $statusColumn)) {
                $statusEntries[] = TextEntry::make($statusColumn)
                    ->label(__('filament-user-profile::user-profile.fields.account_status'))
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state
                        ? __('filament-user-profile::user-profile.status.active')
                        : __('filament-user-profile::user-profile.status.inactive'))
                    ->color(fn ($state): string => $state ? 'success' : 'danger')
                    ->icon(fn ($state) => $state ? Heroicon::OutlinedCheckCircle : Heroicon::OutlinedXCircle);
            }

            if ((bool) config('filament-user-profile.account_status.show_joined_at', true) && $this->userHasColumn($user, 'created_at')) {
                $statusEntries[] = TextEntry::make('created_at')
                    ->label(__('filament-user-profile::user-profile.fields.joined_at'))
                    ->date('Y-m-d')
                    ->placeholder('-');
            }

            if ((bool) config('filament-user-profile.account_status.show_user_id', true)) {
                $statusEntries[] = TextEntry::make('id')
                    ->label(__('filament-user-profile::user-profile.fields.account_id'))
                    ->formatStateUsing(fn ($state): string => "#{$state}")
                    ->badge()
                    ->color('gray');
            }

            if ($statusEntries !== []) {
                $sidebarSections[] = Section::make(__('filament-user-profile::user-profile.sections.account_status'))
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->schema($statusEntries);
            }
        }

        if ($plugin !== null) {
            foreach ($plugin->resolveExtraSidebarSections($user) as $section) {
                $sidebarSections[] = $section;
            }
        }

        $gridChildren = [
            Group::make()
                ->columnSpan($sidebarSections !== [] ? ['default' => 12, 'lg' => 9] : ['default' => 12])
                ->schema($mainSections),
        ];

        if ($sidebarSections !== []) {
            $gridChildren[] = Group::make()
                ->columnSpan(['default' => 12, 'lg' => 3])
                ->schema($sidebarSections);
        }

        return $schema
            ->inlineLabel(false)
            ->components([
                Grid::make(12)
                    ->columnSpanFull()
                    ->schema($gridChildren),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getMultiFactorAuthenticationContentComponent(): ?Component
    {
        if (! Filament::hasMultiFactorAuthentication()) {
            return null;
        }

        $user = Filament::auth()->user();
        $plugin = $this->resolvePlugin();
        $collapsed = $plugin ? $plugin->isTwoFactorSectionCollapsed() : (bool) config('filament-user-profile.two_factor_section.collapsed', true);

        return Section::make(__('filament-panels::auth/pages/edit-profile.multi_factor_authentication.label'))
            ->description(__('filament-user-profile::user-profile.sections.two_factor_description'))
            ->icon(Heroicon::OutlinedDevicePhoneMobile)
            ->collapsible()
            ->collapsed($collapsed)
            ->compact()
            ->divided()
            ->schema(collect(Filament::getMultiFactorAuthenticationProviders())
                ->sortBy(fn (MultiFactorAuthenticationProvider $provider): int => $provider->isEnabled($user) ? 0 : 1)
                ->map(fn (MultiFactorAuthenticationProvider $provider): Component => Group::make($provider->getManagementSchemaComponents())
                    ->statePath($provider->getId()))
                ->all());
    }

    /**
     * @return array<Component>
     */
    protected function buildPasswordFields(Model $user): array
    {
        if (class_exists(PasswordInput::class)) {
            return [
                PasswordInput::make('password')
                    ->forSelfChange($user)
                    ->withCurrentPassword()
                    ->required(false),
            ];
        }

        return [
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, #[SensitiveParameter] array $data): Model
    {
        if (class_exists(PasswordPolicy::class)) {
            $newPassword = $data['password'] ?? null;

            unset(
                $data['password'],
                $data['passwordConfirmation'],
                $data['password_confirmation'],
                $data['current_password'],
            );

            $record = parent::handleRecordUpdate($record, $data);

            if (filled($newPassword)) {
                PasswordPolicy::changePassword(
                    $record,
                    (string) $newPassword,
                    request(),
                    Filament::getAuthGuard(),
                );
            }

            return $record;
        }

        return parent::handleRecordUpdate($record, $data);
    }

    protected function resolvePlugin(): ?UserProfilePlugin
    {
        try {
            $panel = Filament::getCurrentPanel();
            if ($panel !== null && $panel->hasPlugin(UserProfilePlugin::ID)) {
                /** @var UserProfilePlugin $plugin */
                $plugin = $panel->getPlugin(UserProfilePlugin::ID);

                return $plugin;
            }
        } catch (\Throwable) {
            // Ignore outside panel context
        }

        return null;
    }

    protected function userHasColumn(Model $user, string $column): bool
    {
        if (array_key_exists($column, $user->getAttributes())) {
            return true;
        }

        try {
            return DbSchema::connection($user->getConnectionName())->hasColumn($user->getTable(), $column);
        } catch (\Throwable) {
            return false;
        }
    }
}

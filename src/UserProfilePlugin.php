<?php

namespace MajidShafik\FilamentUserProfile;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use MajidShafik\FilamentUserProfile\Pages\UserProfilePage;

class UserProfilePlugin implements Plugin
{
    public const ID = 'filament-user-profile';

    /** @var class-string */
    protected string $profilePageClass = UserProfilePage::class;

    protected bool $registerProfilePage = true;

    protected bool|Closure|null $avatarEnabled = null;

    protected ?string $avatarColumn = null;

    protected ?string $avatarDisk = null;

    protected ?string $avatarDirectory = null;

    protected ?int $avatarMaxSizeKb = null;

    protected ?bool $avatarImageEditor = null;

    protected bool|Closure|null $phoneEnabled = null;

    protected ?string $phoneColumn = null;

    /** @var array<string>|null */
    protected ?array $phoneRules = null;

    protected bool|Closure|null $accountStatusEnabled = null;

    protected ?string $accountStatusColumn = null;

    protected bool|Closure|null $passwordSectionEnabled = null;

    protected ?bool $passwordSectionCollapsed = null;

    protected bool|Closure|null $twoFactorSectionEnabled = null;

    protected ?bool $twoFactorSectionCollapsed = null;

    protected ?Closure $extraProfileFieldsCallback = null;

    protected ?Closure $infoTabsCallback = null;

    protected ?string $infoTabsHeading = null;

    protected ?string $infoTabsDescription = null;

    protected ?Closure $extraSectionsCallback = null;

    protected ?Closure $extraSidebarSectionsCallback = null;

    /** @var array<string> */
    protected array $relationsToLoad = [];

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(static::ID);

        return $plugin;
    }

    public function getId(): string
    {
        return static::ID;
    }

    /**
     * @param  class-string  $pageClass
     */
    public function profilePage(string $pageClass = UserProfilePage::class, bool $register = true): static
    {
        $this->profilePageClass = $pageClass;
        $this->registerProfilePage = $register;

        return $this;
    }

    public function avatar(
        bool|Closure $enabled = true,
        ?string $column = null,
        ?string $disk = null,
        ?string $directory = null,
        ?int $maxSizeKb = null,
        ?bool $imageEditor = null,
    ): static {
        $this->avatarEnabled = $enabled;
        $this->avatarColumn = $column;
        $this->avatarDisk = $disk;
        $this->avatarDirectory = $directory;
        $this->avatarMaxSizeKb = $maxSizeKb;
        $this->avatarImageEditor = $imageEditor;

        return $this;
    }

    /**
     * @param  array<string>|null  $rules
     */
    public function phoneField(bool|Closure $enabled = true, ?string $column = null, ?array $rules = null): static
    {
        $this->phoneEnabled = $enabled;
        $this->phoneColumn = $column;
        $this->phoneRules = $rules;

        return $this;
    }

    public function accountStatus(bool|Closure $enabled = true, ?string $column = null): static
    {
        $this->accountStatusEnabled = $enabled;
        $this->accountStatusColumn = $column;

        return $this;
    }

    public function passwordSection(bool|Closure $enabled = true, ?bool $collapsed = null): static
    {
        $this->passwordSectionEnabled = $enabled;
        $this->passwordSectionCollapsed = $collapsed;

        return $this;
    }

    public function twoFactorSection(bool|Closure $enabled = true, ?bool $collapsed = null): static
    {
        $this->twoFactorSectionEnabled = $enabled;
        $this->twoFactorSectionCollapsed = $collapsed;

        return $this;
    }

    public function extraProfileFields(Closure $callback): static
    {
        $this->extraProfileFieldsCallback = $callback;

        return $this;
    }

    public function infoTabs(Closure $callback, ?string $heading = null, ?string $description = null): static
    {
        $this->infoTabsCallback = $callback;
        $this->infoTabsHeading = $heading;
        $this->infoTabsDescription = $description;

        return $this;
    }

    public function extraSections(Closure $callback): static
    {
        $this->extraSectionsCallback = $callback;

        return $this;
    }

    public function extraSidebarSections(Closure $callback): static
    {
        $this->extraSidebarSectionsCallback = $callback;

        return $this;
    }

    /**
     * @param  array<string>  $relations
     */
    public function loadRelations(array $relations): static
    {
        $this->relationsToLoad = $relations;

        return $this;
    }

    public function isAvatarEnabled(Authenticatable&Model $user): bool
    {
        return $this->evaluateBool($this->avatarEnabled, $user, (bool) config('filament-user-profile.avatar.enabled', true));
    }

    public function getAvatarColumn(): string
    {
        return $this->avatarColumn ?? (string) config('filament-user-profile.avatar.column', 'profile_photo_path');
    }

    public function getAvatarDisk(): string
    {
        return $this->avatarDisk ?? (string) config('filament-user-profile.avatar.disk', 'public');
    }

    public function getAvatarDirectory(): string
    {
        return $this->avatarDirectory ?? (string) config('filament-user-profile.avatar.directory', 'uploads/users_profile_photos');
    }

    public function getAvatarMaxSizeKb(): int
    {
        return $this->avatarMaxSizeKb ?? (int) config('filament-user-profile.avatar.max_size_kb', 2048);
    }

    public function isAvatarImageEditorEnabled(): bool
    {
        return $this->avatarImageEditor ?? (bool) config('filament-user-profile.avatar.image_editor', true);
    }

    public function isPhoneEnabled(Authenticatable&Model $user): bool
    {
        return $this->evaluateBool($this->phoneEnabled, $user, (bool) config('filament-user-profile.phone.enabled', true));
    }

    public function getPhoneColumn(): string
    {
        return $this->phoneColumn ?? (string) config('filament-user-profile.phone.column', 'phone');
    }

    /**
     * @return array<string>
     */
    public function getPhoneRules(): array
    {
        return $this->phoneRules ?? [];
    }

    public function isAccountStatusEnabled(Authenticatable&Model $user): bool
    {
        return $this->evaluateBool($this->accountStatusEnabled, $user, (bool) config('filament-user-profile.account_status.enabled', true));
    }

    public function getAccountStatusColumn(): string
    {
        return $this->accountStatusColumn ?? (string) config('filament-user-profile.account_status.column', 'is_active');
    }

    public function isPasswordSectionEnabled(Authenticatable&Model $user): bool
    {
        return $this->evaluateBool($this->passwordSectionEnabled, $user, (bool) config('filament-user-profile.password_section.enabled', true));
    }

    public function isPasswordSectionCollapsed(): bool
    {
        return $this->passwordSectionCollapsed ?? (bool) config('filament-user-profile.password_section.collapsed', true);
    }

    public function isTwoFactorSectionEnabled(Authenticatable&Model $user): bool
    {
        return $this->evaluateBool($this->twoFactorSectionEnabled, $user, (bool) config('filament-user-profile.two_factor_section.enabled', true));
    }

    public function isTwoFactorSectionCollapsed(): bool
    {
        return $this->twoFactorSectionCollapsed ?? (bool) config('filament-user-profile.two_factor_section.collapsed', true);
    }

    /**
     * @return array<Component>
     */
    public function resolveExtraProfileFields(Authenticatable&Model $user): array
    {
        if ($this->extraProfileFieldsCallback === null) {
            return [];
        }

        return array_values(array_filter((array) ($this->extraProfileFieldsCallback)($user)));
    }

    /**
     * @return array<Tab>
     */
    public function resolveInfoTabs(Authenticatable&Model $user): array
    {
        if ($this->infoTabsCallback === null) {
            return [];
        }

        return array_values(array_filter((array) ($this->infoTabsCallback)($user)));
    }

    public function getInfoTabsHeading(): ?string
    {
        return $this->infoTabsHeading;
    }

    public function getInfoTabsDescription(): ?string
    {
        return $this->infoTabsDescription;
    }

    /**
     * @return array<Component>
     */
    public function resolveExtraSections(Authenticatable&Model $user): array
    {
        if ($this->extraSectionsCallback === null) {
            return [];
        }

        return array_values(array_filter((array) ($this->extraSectionsCallback)($user)));
    }

    /**
     * @return array<Component>
     */
    public function resolveExtraSidebarSections(Authenticatable&Model $user): array
    {
        if ($this->extraSidebarSectionsCallback === null) {
            return [];
        }

        return array_values(array_filter((array) ($this->extraSidebarSectionsCallback)($user)));
    }

    /**
     * @return array<string>
     */
    public function getRelationsToLoad(): array
    {
        return $this->relationsToLoad;
    }

    public function register(Panel $panel): void
    {
        if ($this->registerProfilePage) {
            $panel->profile($this->profilePageClass, isSimple: false);
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }

    protected function evaluateBool(bool|Closure|null $value, Authenticatable&Model $user, bool $default): bool
    {
        if ($value === null) {
            return $default;
        }

        if ($value instanceof Closure) {
            return (bool) $value($user);
        }

        return $value;
    }
}

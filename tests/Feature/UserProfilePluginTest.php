<?php

namespace MajidShafik\FilamentUserProfile\Tests\Feature;

use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use MajidShafik\FilamentUserProfile\Pages\UserProfilePage;
use MajidShafik\FilamentUserProfile\Tests\TestCase;
use MajidShafik\FilamentUserProfile\Tests\TestUser;
use MajidShafik\FilamentUserProfile\UserProfilePlugin;

class UserProfilePluginTest extends TestCase
{
    public function test_plugin_registers_profile_page_on_panel(): void
    {
        $panel = Filament::getPanel('admin');

        $this->assertTrue($panel->hasPlugin(UserProfilePlugin::ID));
        $this->assertSame(UserProfilePage::class, $panel->getProfilePage());
    }

    public function test_profile_page_mounts_cleanly_on_minimal_user_without_optional_columns_or_2fa(): void
    {
        $user = TestUser::create([
            'name' => 'Minimal User',
            'email' => 'minimal@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $page = new UserProfilePage;
        $page->mount();

        $schema = $page->form(Schema::make($page));
        $components = $schema->getComponents();

        $this->assertNotEmpty($components);
    }

    public function test_plugin_hooks_add_extra_fields_tabs_and_sections(): void
    {
        $user = TestUser::create([
            'name' => 'Hooked User',
            'email' => 'hooked@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($user);

        $plugin = UserProfilePlugin::make()
            ->extraProfileFields(fn () => [TextInput::make('employee_no')])
            ->infoTabs(fn () => [Tab::make('Roles')->schema([TextEntry::make('name')])])
            ->extraSections(fn () => [Section::make('Recent Logins')])
            ->extraSidebarSections(fn () => [Section::make('Sidebar Extra')]);

        $this->assertCount(1, $plugin->resolveExtraProfileFields($user));
        $this->assertCount(1, $plugin->resolveInfoTabs($user));
        $this->assertCount(1, $plugin->resolveExtraSections($user));
        $this->assertCount(1, $plugin->resolveExtraSidebarSections($user));
    }

    public function test_plugin_toggles_respect_disabled_settings(): void
    {
        $user = TestUser::create([
            'name' => 'Disabled Features User',
            'email' => 'disabled@example.com',
            'password' => bcrypt('password'),
        ]);

        $plugin = UserProfilePlugin::make()
            ->avatar(false)
            ->phoneField(false)
            ->accountStatus(false)
            ->passwordSection(false)
            ->twoFactorSection(false);

        $this->assertFalse($plugin->isAvatarEnabled($user));
        $this->assertFalse($plugin->isPhoneEnabled($user));
        $this->assertFalse($plugin->isAccountStatusEnabled($user));
        $this->assertFalse($plugin->isPasswordSectionEnabled($user));
        $this->assertFalse($plugin->isTwoFactorSectionEnabled($user));
    }
}

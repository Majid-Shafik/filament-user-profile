<?php

namespace MajidShafik\FilamentUserProfile;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentUserProfileServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-user-profile')
            ->hasConfigFile()
            ->hasTranslations();
    }
}

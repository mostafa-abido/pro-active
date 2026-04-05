<?php

namespace App\Providers;

use App\Models\ContactInfo;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Repositories\Contracts\ContactRepositoryInterface;
use App\Repositories\Contracts\FaqRepositoryInterface;
use App\Repositories\Contracts\GalleryRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use App\Repositories\ContactRepository;
use App\Repositories\FaqRepository;
use App\Repositories\GalleryRepository;
use App\Repositories\ServiceRepository;
use App\Repositories\SettingRepository;
use App\Repositories\TeamMemberRepository;
use App\Repositories\TestimonialRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ServiceRepositoryInterface::class, function () {
            return new ServiceRepository(new Service());
        });

        $this->app->bind(TestimonialRepositoryInterface::class, function () {
            return new TestimonialRepository(new Testimonial());
        });

        $this->app->bind(GalleryRepositoryInterface::class, function () {
            return new GalleryRepository(new GalleryImage());
        });

        $this->app->bind(ContactRepositoryInterface::class, function () {
            return new ContactRepository(new ContactInfo());
        });

        $this->app->bind(SettingRepositoryInterface::class, function () {
            return new SettingRepository(new Setting());
        });

        $this->app->bind(TeamMemberRepositoryInterface::class, function () {
            return new TeamMemberRepository(new TeamMember());
        });

        $this->app->bind(FaqRepositoryInterface::class, function () {
            return new FaqRepository(new Faq());
        });
    }
}

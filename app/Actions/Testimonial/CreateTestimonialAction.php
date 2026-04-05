<?php

namespace App\Actions\Testimonial;

use App\DTOs\TestimonialDTO;
use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Http\UploadedFile;

class CreateTestimonialAction
{
    public function __construct(
        private readonly TestimonialRepositoryInterface $repository
    ) {}

    public function execute(array $data, ?UploadedFile $image = null): Testimonial
    {
        if ($image) {
            $data['image'] = $image->store('testimonials', 'public');
        }

        return $this->repository->create(TestimonialDTO::fromRequest($data));
    }
}

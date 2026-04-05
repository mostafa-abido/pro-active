<?php

namespace App\Actions\Testimonial;

use App\DTOs\TestimonialDTO;
use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateTestimonialAction
{
    public function __construct(
        private readonly TestimonialRepositoryInterface $repository
    ) {}

    public function execute(int $id, array $data, ?UploadedFile $image = null): Testimonial
    {
        if ($image) {
            $existing = $this->repository->find($id);
            if ($existing?->image) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $image->store('testimonials', 'public');
        }

        return $this->repository->update($id, TestimonialDTO::fromRequest($data));
    }
}

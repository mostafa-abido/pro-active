<?php

namespace App\Actions\Testimonial;

use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class DeleteTestimonialAction
{
    public function __construct(
        private readonly TestimonialRepositoryInterface $repository
    ) {}

    public function execute(int $id): bool
    {
        $testimonial = $this->repository->find($id);

        if ($testimonial?->image) {
            Storage::disk('public')->delete($testimonial->image);
        }

        return $this->repository->delete($id);
    }
}

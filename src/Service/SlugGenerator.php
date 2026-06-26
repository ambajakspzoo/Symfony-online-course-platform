<?php

namespace App\Service;

use App\Entity\Course;
use App\Repository\CourseRepository;

final class SlugGenerator
{
    public function __construct(private readonly CourseRepository $courseRepository) {}

    public function fromTitle(string $title): string
    {
        $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $title) ?? '', '-'));
        if ($base === '') {
            $base = 'course';
        }
        $slug = $base;
        $i = 1;
        while ($this->courseRepository->findOneBySlug($slug) !== null) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
}

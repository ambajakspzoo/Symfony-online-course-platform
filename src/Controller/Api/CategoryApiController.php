<?php

namespace App\Controller\Api;

use App\Repository\CategoryRepository;
use App\Serializer\EntityNormalizer;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
class CategoryApiController extends AbstractApiController
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
        private readonly EntityNormalizer $normalizer,
    ) {}

    #[Route('', name: 'api_categories_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->jsonOk(array_map(
            fn ($c) => $this->normalizer->category($c),
            $this->categoryRepository->findAllOrdered(),
        ));
    }
}

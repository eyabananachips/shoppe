<?php

namespace App\Controllers;

use App\Models\ProductModel;

class SearchController extends BaseController
{
    protected ProductModel $productModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->productModel = new ProductModel();
    }

    // ----------------------------------------------------------------
    // GET /search  — main results page
    // ----------------------------------------------------------------
    public function index()
    {
        $q         = trim($this->request->getGet('q') ?? '');
        $category  = $this->request->getGet('category') ?? '';
        $minPrice  = $this->request->getGet('min_price') ?? '';
        $maxPrice  = $this->request->getGet('max_price') ?? '';
        $minRating = $this->request->getGet('min_rating') ?? '';
        $condition = $this->request->getGet('condition') ?? '';
        $inStock   = $this->request->getGet('in_stock') ?? '';
        $sort      = $this->request->getGet('sort') ?? 'relevance';
        $page      = max(1, (int)($this->request->getGet('page') ?? 1));
        $perPage   = 20;

        $filters = compact('q','category','minPrice','maxPrice','minRating','condition','inStock','sort','page','perPage');

        $products   = $this->productModel->advancedSearch($filters);
        $total      = $this->productModel->advancedSearchCount($filters);
        $totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
        $categories = $this->productModel->getCategoryFacets($q);
        $priceRange = $this->productModel->getPriceRange($filters);

        return view('search/results', [
            'filters'    => $filters,
            'products'   => $products,
            'total'      => $total,
            'totalPages' => $totalPages,
            'categories' => $categories,
            'priceRange' => $priceRange,
            'title'      => $q ? 'Search: ' . $q : 'Search Products',
        ]);
    }

    // ----------------------------------------------------------------
    // GET /search/autocomplete?q=...  — JSON keyword suggestions
    // ----------------------------------------------------------------
    public function autocomplete()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $q = trim($this->request->getGet('q') ?? '');
        if (strlen($q) < 2) {
            return $this->response->setJSON([]);
        }

        $suggestions = $this->productModel->autocompleteSuggestions($q);
        return $this->response->setJSON($suggestions);
    }

    // ----------------------------------------------------------------
    // GET /search/quick?q=...  — JSON quick-search dropdown results
    // ----------------------------------------------------------------
    public function quick()
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $q = trim($this->request->getGet('q') ?? '');
        if (strlen($q) < 2) {
            return $this->response->setJSON(['products' => [], 'total' => 0, 'query' => $q]);
        }

        $products = $this->productModel->quickSearch($q, 6);
        $total    = $this->productModel->quickSearchCount($q);

        return $this->response->setJSON([
            'products' => $products,
            'total'    => $total,
            'query'    => $q,
        ]);
    }
}

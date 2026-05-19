<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'product_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'seller_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'primary_img_url',
        'gallery_imgs',
        'colors',
        'sizes',
        'ratings',
        'orders_count',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ----------------------------------------------------------------
    // Quick-search: returns up to $limit products matching $q
    // Joins categories so category_name is available in results.
    // Falls back gracefully if no categories table exists.
    // ----------------------------------------------------------------
    public function quickSearch(string $q, int $limit = 6): array
    {
        $like = '%' . $q . '%';

        return $this->db->query(
            "SELECT
                p.product_id  AS id,
                p.name,
                p.price,
                p.primary_img_url AS image,
                COALESCE(c.name, '') AS category_name
             FROM products p
             LEFT JOIN categories c ON c.category_id = p.category_id
             WHERE p.name LIKE ?
                OR p.description LIKE ?
             ORDER BY
                CASE WHEN p.name LIKE ? THEN 0 ELSE 1 END,
                p.orders_count DESC
             LIMIT ?",
            [$like, $like, $q . '%', $limit]
        )->getResultArray();
    }

    // ----------------------------------------------------------------
    // Count of all products matching $q (for "See all N results" footer)
    // ----------------------------------------------------------------
    public function quickSearchCount(string $q): int
    {
        $like = '%' . $q . '%';

        $row = $this->db->query(
            "SELECT COUNT(*) AS cnt
             FROM products
             WHERE name LIKE ? OR description LIKE ?",
            [$like, $like]
        )->getRowArray();

        return (int)($row['cnt'] ?? 0);
    }

    // ----------------------------------------------------------------
    // Advanced search (results page)
    // ----------------------------------------------------------------
    public function advancedSearch(array $f): array
    {
        $db = $this->db;
        $sql = "SELECT
                    p.product_id        AS id,
                    p.name,
                    p.price,
                    p.stock,
                    p.primary_img_url   AS image,
                    p.ratings           AS rating_avg,
                    p.orders_count,
                    p.created_at,
                    NULL                AS `condition`,
                    NULL                AS rating_count,
                    COALESCE(c.name,'') AS category_name
                FROM products p
                LEFT JOIN categories c ON c.category_id = p.category_id
                WHERE 1=1";
        $binds = [];

        if (!empty($f['q'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $binds[] = '%' . $f['q'] . '%';
            $binds[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $sql .= " AND p.category_id = ?";
            $binds[] = $f['category'];
        }
        if ($f['minPrice'] !== '') {
            $sql .= " AND p.price >= ?";
            $binds[] = (float)$f['minPrice'];
        }
        if ($f['maxPrice'] !== '') {
            $sql .= " AND p.price <= ?";
            $binds[] = (float)$f['maxPrice'];
        }
        if (!empty($f['inStock'])) {
            $sql .= " AND p.stock > 0";
        }

        $sortMap = [
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'newest'     => 'p.created_at DESC',
            'popular'    => 'p.orders_count DESC',
            'relevance'  => 'p.orders_count DESC',
        ];
        $sort = $sortMap[$f['sort'] ?? 'relevance'] ?? 'p.orders_count DESC';
        $sql .= " ORDER BY $sort";

        $perPage = max(1, (int)($f['perPage'] ?? 20));
        $page    = max(1, (int)($f['page'] ?? 1));
        $offset  = ($page - 1) * $perPage;
        $sql .= " LIMIT ? OFFSET ?";
        $binds[] = $perPage;
        $binds[] = $offset;

        return $db->query($sql, $binds)->getResultArray();
    }

    public function advancedSearchCount(array $f): int
    {
        $db = $this->db;
        $sql = "SELECT COUNT(*) AS cnt FROM products p WHERE 1=1";
        $binds = [];

        if (!empty($f['q'])) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $binds[] = '%' . $f['q'] . '%';
            $binds[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $sql .= " AND p.category_id = ?";
            $binds[] = $f['category'];
        }
        if ($f['minPrice'] !== '') {
            $sql .= " AND p.price >= ?";
            $binds[] = (float)$f['minPrice'];
        }
        if ($f['maxPrice'] !== '') {
            $sql .= " AND p.price <= ?";
            $binds[] = (float)$f['maxPrice'];
        }
        if (!empty($f['inStock'])) {
            $sql .= " AND p.stock > 0";
        }

        $row = $db->query($sql, $binds)->getRowArray();
        return (int)($row['cnt'] ?? 0);
    }

    public function getCategoryFacets(string $q): array
    {
        $like = '%' . $q . '%';
        return $this->db->query(
            "SELECT c.category_id AS id, c.name, COUNT(*) AS product_count
             FROM products p
             LEFT JOIN categories c ON c.category_id = p.category_id
             WHERE p.name LIKE ? OR p.description LIKE ?
             GROUP BY c.category_id, c.name
             ORDER BY product_count DESC
             LIMIT 10",
            [$like, $like]
        )->getResultArray();
    }

    public function getPriceRange(array $f): array
    {
        $db = $this->db;
        $sql = "SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM products WHERE 1=1";
        $binds = [];
        if (!empty($f['q'])) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $binds[] = '%' . $f['q'] . '%';
            $binds[] = '%' . $f['q'] . '%';
        }
        $row = $db->query($sql, $binds)->getRowArray();
        return [
            'min' => (float)($row['min_price'] ?? 0),
            'max' => (float)($row['max_price'] ?? 0),
        ];
    }

    public function autocompleteSuggestions(string $q): array
    {
        $like = $q . '%';
        $rows = $this->db->query(
            "SELECT DISTINCT p.name, COALESCE(c.name,'') AS category_name
             FROM products p
             LEFT JOIN categories c ON c.category_id = p.category_id
             WHERE p.name LIKE ?
             ORDER BY p.name
             LIMIT 8",
            [$like]
        )->getResultArray();

        // Map to the shape the autocomplete JS expects: {label, category}
        return array_map(fn($r) => [
            'label'    => $r['name'],
            'category' => $r['category_name'],
        ], $rows);
    }
}
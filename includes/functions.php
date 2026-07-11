<?php

if (!defined('BASE_URL')) {
    exit('No direct script access allowed.');
}

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

function getCategories()
{
    global $pdo;

    $stmt = $pdo->query("
        SELECT *
        FROM categories
        WHERE status='active'
        ORDER BY name ASC
    ");

    return $stmt->fetchAll();
}

/*
|--------------------------------------------------------------------------
| Featured Businesses
|--------------------------------------------------------------------------
*/

function getFeaturedBusinesses($limit = 6)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT *
        FROM businesses
        WHERE status='approved'
        AND featured=1
        ORDER BY rating DESC, views DESC
        LIMIT :lim
    ");

    $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/*
|--------------------------------------------------------------------------
| Latest Businesses
|--------------------------------------------------------------------------
*/

function getLatestBusinesses($limit = 6)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT *
        FROM businesses
        WHERE status='approved'
        ORDER BY created_at DESC
        LIMIT :lim
    ");

    $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/*
|--------------------------------------------------------------------------
| Business by slug
|--------------------------------------------------------------------------
*/

function getBusinessBySlug($slug)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT
            b.*,
            c.name AS category_name
        FROM businesses b
        LEFT JOIN categories c
            ON b.category_id=c.id
        WHERE b.slug=?
        LIMIT 1
    ");

    $stmt->execute([$slug]);

    return $stmt->fetch();
}

/*
|--------------------------------------------------------------------------
| Statistics
|--------------------------------------------------------------------------
*/

function getStatistics()
{
    global $pdo;

    return [

        'businesses' => $pdo->query("
            SELECT COUNT(*) FROM businesses
            WHERE status='approved'
        ")->fetchColumn(),

        'categories' => $pdo->query("
            SELECT COUNT(*) FROM categories
            WHERE status='active'
        ")->fetchColumn(),

        'cities' => $pdo->query("
            SELECT COUNT(DISTINCT city)
            FROM businesses
            WHERE status='approved'
        ")->fetchColumn(),

        'reviews' => tableExists('reviews')
            ? $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn()
            : 0

    ];
}

/*
|--------------------------------------------------------------------------
| Increment Views
|--------------------------------------------------------------------------
*/

function incrementBusinessViews($slug)
{
    global $pdo;

    $stmt = $pdo->prepare("
        UPDATE businesses
        SET views=views+1
        WHERE slug=?
    ");

    $stmt->execute([$slug]);
}

/*
|--------------------------------------------------------------------------
| Check if table exists
|--------------------------------------------------------------------------
*/

function tableExists($table)
{
    global $pdo;

    $stmt = $pdo->prepare("
        SHOW TABLES LIKE ?
    ");

    $stmt->execute([$table]);

    return $stmt->fetchColumn() !== false;
}

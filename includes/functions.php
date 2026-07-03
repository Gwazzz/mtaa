<?php

/**
 * ---------------------------------------------------------
 * MTAA Database Functions
 * ---------------------------------------------------------
 */

if (!defined('BASE_URL')) {
    exit('No direct script access allowed.');
}

/**
 * Get all active categories
 */
function getCategories()
{
    global $conn;

    $sql = "
        SELECT *
        FROM categories
        WHERE status='active'
        ORDER BY name ASC
    ";

    return $conn->query($sql);
}

/**
 * Get featured businesses
 */
function getFeaturedBusinesses($limit = 6)
{
    global $conn;

    $limit = (int)$limit;

    $sql = "
        SELECT *
        FROM businesses
        WHERE status='approved'
        AND featured = 1
        ORDER BY rating DESC, views DESC
        LIMIT $limit
    ";

    return $conn->query($sql);
}

/**
 * Get latest businesses
 */
function getLatestBusinesses($limit = 6)
{
    global $conn;

    $limit = (int)$limit;

    $sql = "
        SELECT *
        FROM businesses
        WHERE status='approved'
        ORDER BY created_at DESC
        LIMIT $limit
    ";

    return $conn->query($sql);
}

/**
 * Get business by slug
 */
function getBusinessBySlug($slug)
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT
            businesses.*,
            categories.name AS category_name
        FROM businesses
        LEFT JOIN categories
            ON businesses.category_id = categories.id
        WHERE businesses.slug = ?
        LIMIT 1
    ");

    $stmt->bind_param("s", $slug);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

/**
 * Get site statistics
 */
function getStatistics()
{
    global $conn;

    $stats = [];

    $stats['businesses'] = $conn->query("
        SELECT COUNT(*) AS total
        FROM businesses
        WHERE status='approved'
    ")->fetch_assoc()['total'];

    $stats['categories'] = $conn->query("
        SELECT COUNT(*) AS total
        FROM categories
        WHERE status='active'
    ")->fetch_assoc()['total'];

    $stats['cities'] = $conn->query("
        SELECT COUNT(DISTINCT city) AS total
        FROM businesses
        WHERE status='approved'
    ")->fetch_assoc()['total'];

    // Avoid errors if the reviews table doesn't exist yet.
    $check = $conn->query("SHOW TABLES LIKE 'reviews'");

    if ($check && $check->num_rows > 0) {
        $stats['reviews'] = $conn->query("
            SELECT COUNT(*) AS total
            FROM reviews
        ")->fetch_assoc()['total'];
    } else {
        $stats['reviews'] = 0;
    }

    return $stats;
}

/**
 * Increment business views
 */
function incrementBusinessViews($slug)
{
    global $conn;

    $stmt = $conn->prepare("
        UPDATE businesses
        SET views = views + 1
        WHERE slug = ?
    ");

    $stmt->bind_param("s", $slug);
    $stmt->execute();
}
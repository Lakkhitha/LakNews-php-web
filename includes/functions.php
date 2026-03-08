<?php

/**
 * Security & Input Validation Functions
 */

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function validateInteger($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false;
}

function createSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string), '-'));
    return $slug;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Authentication Functions
 */


function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if user is admin and redirect if not
 * @return void
 */
function checkAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

/**
 * Formatting & Display Functions
 */

/**
 * Get human-readable time difference
 * @param string $datetime The datetime string
 * @return string Time ago format
 */
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    if ($difference < 60) {
        return $difference . ' seconds ago';
    } elseif ($difference < 3600) {
        return floor($difference / 60) . ' minutes ago';
    } elseif ($difference < 86400) {
        return floor($difference / 3600) . ' hours ago';
    } elseif ($difference < 604800) {
        return floor($difference / 86400) . ' days ago';
    } else {
        return date('F j, Y', $timestamp);
    }
}

/**
 * Format datetime string to readable format
 * @param string $datetime The datetime string
 * @return string Formatted date
 */
function formatDate($datetime) {
    return date('F j, Y g:i A', strtotime($datetime));
}

/**
 * Truncate text to specified length
 * @param string $text The text to truncate
 * @param int $length Maximum length (default: 150)
 * @return string Truncated text
 */
function truncate($text, $length = 150) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

/**
 * Database Query Functions - News
 */

/**
 * Get all categories
 * @return array List of categories
 */
function getCategories() {
    global $conn;
    $query = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get category by ID
 * @param int $id Category ID
 * @return array|null Category data or null
 */
function getCategoryById($id) {
    global $conn;
    $id = intval($id);
    $query = "SELECT * FROM categories WHERE id = $id";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get news by category
 * @param int $category_id Category ID
 * @param int $limit Maximum results (default: 10)
 * @return array List of news articles
 */
function getNewsByCategory($category_id, $limit = 10) {
    global $conn;
    $category_id = intval($category_id);
    $limit = intval($limit);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.category_id = $category_id AND n.status = 'published' 
              ORDER BY n.published_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get latest news articles
 * @param int $limit Maximum results (default: 10)
 * @return array List of news articles
 */
function getLatestNews($limit = 10) {
    global $conn;
    $limit = intval($limit);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.status = 'published' 
              ORDER BY n.published_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get featured news (most viewed)
 * @param int $limit Maximum results (default: 4)
 * @return array List of featured news
 */
function getFeaturedNews($limit = 4) {
    global $conn;
    $limit = intval($limit);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.status = 'published' 
              ORDER BY n.views DESC, n.published_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * Get news by ID
 * @param int $id News ID
 * @return array|null News data or null
 */
function getNewsById($id) {
    global $conn;
    $id = intval($id);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.id = $id";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Get news by URL slug
 * @param string $slug News slug
 * @return array|null News data or null
 */
function getNewsBySlug($slug) {
    global $conn;
    $slug = sanitize($slug);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE n.slug = '$slug' AND n.status = 'published'";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc() : null;
}

/**
 * Increment article view count
 * @param int $id News ID
 * @return void
 */
function incrementViews($id) {
    global $conn;
    $id = intval($id);
    $query = "UPDATE news SET views = views + 1 WHERE id = $id";
    $conn->query($query);
}

/**
 * Get statistics functions
 */

/**
 * Get total count of news articles
 * @return int Total count
 */
function getTotalNews() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM news";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

/**
 * Get total count of categories
 * @return int Total count
 */
function getTotalCategories() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM categories";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

/**
 * Get total count of users
 * @return int Total count
 */
function getTotalUsers() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM users";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

/**
 * Get total count of comments
 * @return int Total count
 */
function getTotalComments() {
    global $conn;
    $query = "SELECT COUNT(*) as total FROM comments";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function searchNews($keyword, $limit = 20) {
    global $conn;
    $keyword = sanitize($keyword);
    $limit = intval($limit);
    $query = "SELECT n.*, c.name as category_name, c.slug as category_slug, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              WHERE (n.title LIKE '%$keyword%' OR n.content LIKE '%$keyword%' OR n.excerpt LIKE '%$keyword%') 
              AND n.status = 'published' 
              ORDER BY n.published_at DESC LIMIT $limit";
    $result = $conn->query($query);
    return $result->fetch_all(MYSQLI_ASSOC);
}

?>

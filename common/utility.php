<?php
class Utility
{   public static function formatRupee($amount) {
        return '₹' . number_format((float)$amount, 2);
    }
    public static function showFlashMessage($key, $default = null)
    {
        if (isset($_SESSION['flash'], $_SESSION['flash']['status'], $_SESSION['flash']['message'])) {
            include Config::get('base_path') . 'app/views/common/flash_message.php';
        }
    }

    public static function setFlashMessage($message, $status = 'success')
    {
        $_SESSION['flash'] = [
            'status' => $status, // 'success' or 'danger' for failure
            'message' => $message
        ];
    }

    /**
     * Redirect to a given path using query string format for current MVC.
     * 
     * Examples:
     *  "/"                => "/mvc/"
     *  "/user"            => "/mvc/?controller=user"
     *  "/user/create"     => "/mvc/?controller=user&action=create"
     *  "/user/edit/1"     => "/mvc/?controller=user&action=edit&id=1"
     *  "/user/edit/1?foo=bar" => "/mvc/?controller=user&action=edit&id=1&foo=bar"
     *
     * @param string $path Clean path starting with "/"
     */
    public static function redirect(string $path)
    {
        $url = Config::get('base_url');

        // Remove leading/trailing slashes
        $path = trim($path, '/');

        if ($path === '') {
            header("Location: $url");
            exit;
        }

        // Split path and query string
        $parts = explode('?', $path, 2);
        $pathSegments = explode('/', $parts[0]);

        $query = [];

        if (isset($pathSegments[0]) && $pathSegments[0] !== '') {
            $query['controller'] = array_shift($pathSegments);
        }

        if (isset($pathSegments[0]) && $pathSegments[0] !== '') {
            $query['action'] = array_shift($pathSegments);
        }

        if (isset($pathSegments[0]) && $pathSegments[0] !== '') {
            $query['id'] = array_shift($pathSegments);
        }

        // Re-add remaining segments as extra params (optional)
        foreach ($pathSegments as $i => $segment) {
            $query['param' . ($i + 1)] = $segment;
        }

        // Merge existing query string
        if (isset($parts[1])) {
            parse_str($parts[1], $extraQuery);
            $query = array_merge($query, $extraQuery);
        }

        $queryString = http_build_query($query);
        $finalUrl = $url . '?' . $queryString;

        header("Location: $finalUrl");
        exit;
    }

    public static function getOffset($page, $limit)
    {
        // Calculate offset
        return ($page - 1) * $limit;
    }

    public static function getPages($total_records, $cur_page, $limit_per_page, $num_links = 5)
    {
        if ($total_records <= $limit_per_page)
            return '';

        $total_pages = ceil($total_records / $limit_per_page);
        $cur_page = max(1, min($cur_page, $total_pages));

        // Preserve current URL parameters (except page)
        $queryParams = $_GET;
        unset($queryParams['page']); // we'll override page manually later

        // Build base URL with existing params
        $baseUrl = strtok($_SERVER['REQUEST_URI'], '?'); // current script path
        $baseQuery = http_build_query($queryParams);

        $pageLinks = '<nav><ul class="pagination justify-content-center">';

        // Previous button
        $prev_page = $cur_page - 1;
        $prev_disabled = ($cur_page <= 1) ? ' disabled' : '';
        $pageLinks .= '<li class="page-item' . $prev_disabled . '">
        <a class="page-link" href="' . $baseUrl . '?' . $baseQuery . '&page=' . $prev_page . '">&laquo;</a>
    </li>';

        // Calculate visible range
        $start = max(1, $cur_page - floor($num_links / 2));
        $end = min($total_pages, $start + $num_links - 1);
        $start = max(1, $end - $num_links + 1);

        // Page number links
        for ($i = $start; $i <= $end; $i++) {
            $active = ($i == $cur_page) ? ' active' : '';
            $pageLinks .= '<li class="page-item' . $active . '">
            <a class="page-link" href="' . $baseUrl . '?' . $baseQuery . '&page=' . $i . '">' . $i . '</a>
        </li>';
        }

        // Next button
        $next_page = $cur_page + 1;
        $next_disabled = ($cur_page >= $total_pages) ? ' disabled' : '';
        $pageLinks .= '<li class="page-item' . $next_disabled . '">
        <a class="page-link" href="' . $baseUrl . '?' . $baseQuery . '&page=' . $next_page . '">&raquo;</a>
    </li>';

        $pageLinks .= '</ul></nav>';

        return $pageLinks;
    }
    /**
     * Convert clean path to query string MVC format.
     * 
     * Examples:
     * "/" or "/home" or "/home/index"     => ""
     * "/user"                             => "?controller=user"
     * "/user/create"                      => "?controller=user&action=create"
     * "/user/edit/1"                      => "?controller=user&action=edit&id=1"
     * "/user/edit/1?foo=bar"              => "?controller=user&action=edit&id=1&foo=bar"
     */
    public static function pathToQuery(string $path): string
    {
        // Remove leading/trailing slashes
        $path = trim($path, '/');

        // Empty path or default home/index
        if ($path === '' || $path === 'home' || $path === 'home/index') {
            return ''; // no query string needed
        }

        // Split path and query string
        $parts = explode('?', $path, 2);
        $segments = explode('/', $parts[0]);
        
        $query = [];

        // Controller
        if (isset($segments[0]) && $segments[0] !== '') {
            $query['controller'] = array_shift($segments);
        }

        // Action
        if (isset($segments[0]) && $segments[0] !== '') {
            $query['action'] = array_shift($segments);
        }

        // ID
        if (isset($segments[0]) && $segments[0] !== '') {
            $query['id'] = array_shift($segments);
        }

        // Any remaining segments as additional parameters
        foreach ($segments as $i => $seg) {
            $query['param' . ($i + 1)] = $seg;
        }

        // Merge existing query string if present
        if (isset($parts[1])) {
            parse_str($parts[1], $extraQuery);
            $query = array_merge($query, $extraQuery);
        }

        // Build query string
        $queryString = http_build_query($query);

        return $queryString ? "?$queryString" : '';
    }
}

<?php

class ApiHealthController extends Controller
{
    public function __construct(private PDO $db) {}

    public function health(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            ApiResponse::options();
            return;
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                throw new ApiException(405, 'method_not_allowed', 'Only GET is allowed for health checks.');
            }
            $this->db->query('SELECT 1')->fetchColumn();
            $config = require __DIR__ . '/../../config/app.php';
            ApiResponse::success([
                'status' => 'ok',
                'database' => 'connected',
                'environment' => $config['environment'],
                'api_base_url' => $config['api_base_url'],
                'timestamp' => gmdate('c'),
            ]);
        } catch (ApiException $e) {
            ApiResponse::error($e);
        } catch (Throwable $e) {
            error_log($e->__toString());
            ApiResponse::error(new ApiException(
                503,
                'service_unavailable',
                'The service is temporarily unavailable.'
            ));
        }
    }
}

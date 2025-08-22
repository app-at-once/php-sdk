<?php

namespace AppAtOnce;

/**
 * Constants for AppAtOnce PHP SDK
 */
class Constants
{
    /**
     * SDK Version
     */
    public const VERSION = '2.0.0';

    /**
     * Base URLs
     */
    public const BASE_URL = 'https://api.appatonce.com/api/v1';
    public const REALTIME_URL = 'wss://api.appatonce.com';
    public const WEBSOCKET_PATH = '/socket.io/';

    /**
     * Default configuration values
     */
    public const DEFAULT_TIMEOUT = 120;
    public const DEFAULT_CONNECT_TIMEOUT = 30;
    public const DEFAULT_READ_TIMEOUT = 120;
    public const MAX_RETRIES = 3;
    public const RETRY_DELAY = 1000; // milliseconds

    /**
     * HTTP Headers
     */
    public const HEADER_API_KEY = 'x-api-key';
    public const HEADER_CONTENT_TYPE = 'Content-Type';
    public const HEADER_USER_AGENT = 'User-Agent';
    public const HEADER_TRANSACTION_ID = 'X-Transaction-ID';

    /**
     * Content Types
     */
    public const CONTENT_TYPE_JSON = 'application/json';
    public const CONTENT_TYPE_FORM = 'multipart/form-data';

    /**
     * Error Codes
     */
    public const ERROR_INVALID_API_KEY = 'INVALID_API_KEY';
    public const ERROR_NETWORK = 'NETWORK_ERROR';
    public const ERROR_TIMEOUT = 'TIMEOUT_ERROR';
    public const ERROR_VALIDATION = 'VALIDATION_ERROR';
    public const ERROR_PERMISSION = 'PERMISSION_ERROR';
    public const ERROR_NOT_FOUND = 'NOT_FOUND';
    public const ERROR_CONFLICT = 'CONFLICT_ERROR';
    public const ERROR_RATE_LIMIT = 'RATE_LIMIT_ERROR';
    public const ERROR_SERVER = 'SERVER_ERROR';

    /**
     * WebSocket Events
     */
    public const WS_EVENT_CONNECT = 'connect';
    public const WS_EVENT_DISCONNECT = 'disconnect';
    public const WS_EVENT_ERROR = 'error';
    public const WS_EVENT_MESSAGE = 'message';
    public const WS_EVENT_TABLE_UPDATE = 'table:update';
    public const WS_EVENT_TABLE_INSERT = 'table:insert';
    public const WS_EVENT_TABLE_DELETE = 'table:delete';

    /**
     * Query Operators
     */
    public const OP_EQ = 'eq';
    public const OP_NEQ = 'neq';
    public const OP_GT = 'gt';
    public const OP_GTE = 'gte';
    public const OP_LT = 'lt';
    public const OP_LTE = 'lte';
    public const OP_LIKE = 'like';
    public const OP_ILIKE = 'ilike';
    public const OP_IN = 'in';
    public const OP_NOT_IN = 'not_in';
    public const OP_IS_NULL = 'is_null';
    public const OP_IS_NOT_NULL = 'is_not_null';

    /**
     * Order directions
     */
    public const ORDER_ASC = 'asc';
    public const ORDER_DESC = 'desc';

    /**
     * Aggregation functions
     */
    public const AGG_COUNT = 'count';
    public const AGG_SUM = 'sum';
    public const AGG_AVG = 'avg';
    public const AGG_MIN = 'min';
    public const AGG_MAX = 'max';

    /**
     * File upload constants
     */
    public const MAX_FILE_SIZE = 50 * 1024 * 1024; // 50MB
    public const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    public const ALLOWED_DOCUMENT_TYPES = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
    public const ALLOWED_VIDEO_TYPES = ['mp4', 'avi', 'mov', 'wmv', 'webm'];
    public const ALLOWED_AUDIO_TYPES = ['mp3', 'wav', 'ogg', 'aac', 'm4a'];

    /**
     * Cache expiry times (seconds)
     */
    public const CACHE_SHORT = 300; // 5 minutes
    public const CACHE_MEDIUM = 1800; // 30 minutes
    public const CACHE_LONG = 3600; // 1 hour
    public const CACHE_VERY_LONG = 86400; // 24 hours

    /**
     * Rate limiting
     */
    public const RATE_LIMIT_REQUESTS_PER_MINUTE = 1000;
    public const RATE_LIMIT_REQUESTS_PER_HOUR = 10000;

    /**
     * Pagination defaults
     */
    public const DEFAULT_PAGE_SIZE = 25;
    public const MAX_PAGE_SIZE = 1000;

    /**
     * Environment variables
     */
    public const ENV_API_KEY = 'APPATONCE_API_KEY';
    public const ENV_BASE_URL = 'APPATONCE_BASE_URL';
    public const ENV_DEBUG = 'APPATONCE_DEBUG';
    public const ENV_TIMEOUT = 'APPATONCE_TIMEOUT';

    /**
     * User agent string
     */
    public static function getUserAgent(): string
    {
        return sprintf(
            'AppAtOnce-PHP-SDK/%s (PHP/%s)',
            self::VERSION,
            PHP_VERSION
        );
    }

    /**
     * Check if debug mode is enabled
     */
    public static function isDebugEnabled(): bool
    {
        return filter_var(
            $_ENV[self::ENV_DEBUG] ?? $_SERVER[self::ENV_DEBUG] ?? false,
            FILTER_VALIDATE_BOOLEAN
        );
    }

    /**
     * Get base URL from environment or default
     */
    public static function getBaseUrl(): string
    {
        return $_ENV[self::ENV_BASE_URL] ?? $_SERVER[self::ENV_BASE_URL] ?? self::BASE_URL;
    }

    /**
     * Get timeout from environment or default
     */
    public static function getTimeout(): int
    {
        $timeout = $_ENV[self::ENV_TIMEOUT] ?? $_SERVER[self::ENV_TIMEOUT] ?? self::DEFAULT_TIMEOUT;
        return (int) $timeout;
    }
}
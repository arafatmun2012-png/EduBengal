<?php
/**
 * EduBengal - API Keys Configuration
 * Replace placeholder keys with your own before the science fair demo.
 */

declare(strict_types=1);

// YouTube Data API v3 - https://console.cloud.google.com/apis/credentials
define('YOUTUBE_API_KEY', 'YOUR_YOUTUBE_API_KEY_HERE');

// Google Gemini API - https://aistudio.google.com/apikey
define('GEMINI_API_KEY', 'YOUR_GEMINI_API_KEY_HERE');

define('GEMINI_MODEL', 'gemini-2.5-flash');
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models/' . GEMINI_MODEL . ':generateContent');

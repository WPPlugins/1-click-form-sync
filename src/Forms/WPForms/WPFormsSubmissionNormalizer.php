<?php
declare(strict_types=1);


namespace OneClickFormSync\Forms\WPForms;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Forms\DTO\NormalizedSubmission;
use OneClickFormSync\Forms\DTO\SubmissionField;

/**
 * Normalizes WPForms submission data into NormalizedSubmission DTOs.
 */
class WPFormsSubmissionNormalizer
{
    /**
     * Normalize WPForms submitted entry fields.
     *
     * @param array  $submissionData Array containing 'fields' and 'form_data'.
     * @param string $customParamsString Comma-separated list of custom query parameters to track.
     * @return NormalizedSubmission
     */
    public function normalize(array $submissionData, string $customParamsString = ''): NormalizedSubmission
    {
        $rawFields = $submissionData['fields'] ?? [];
        $formData  = $submissionData['form_data'] ?? [];
        $formId    = (string)($formData['id'] ?? '');
        $formName  = (string)($formData['settings']['form_title'] ?? '');

        $ignoredTypes = [
            'pagebreak',
            'html',
            'divider',
            'captcha',
            'recaptcha',
            'turnstile',
            'hcaptcha',
            'step',
        ];

        $fields = [];
        foreach ($rawFields as $fieldId => $fieldData) {
            if (is_object($fieldData)) {
                $type  = strtolower(trim((string)($fieldData->type ?? $fieldData->field_type ?? '')));
                $id    = (string)($fieldData->id ?? $fieldId);
                $label = (string)($fieldData->name ?? $fieldData->title ?? $fieldData->label ?? $id);
                $value = $fieldData->value ?? '';
            } else {
                $type  = strtolower(trim((string)($fieldData['type'] ?? $fieldData['field_type'] ?? '')));
                $id    = (string)($fieldData['id'] ?? $fieldId);
                $label = (string)($fieldData['name'] ?? $fieldData['title'] ?? $fieldData['label'] ?? $id);
                $value = $fieldData['value'] ?? '';
            }

            if (!empty($type) && in_array($type, $ignoredTypes, true)) {
                continue;
            }

            if (empty($type) && (strtolower(trim($id)) === 'step' || strtolower(trim($label)) === 'step')) {
                continue;
            }

            $fields[] = new SubmissionField($id, $label, $value);
        }

        // Collect metadata/visitor details.
        $userId = get_current_user_id();
        $userEmail = '';
        if ($userId > 0) {
            $currentUser = wp_get_current_user();
            $userEmail = $currentUser->user_email;
        }

        // Get submission page URL.
        $pageUrl = '';
        if (isset($_POST['referrer'])) {
            $pageUrl = esc_url_raw(wp_unslash($_POST['referrer']));
        } elseif (isset($_SERVER['HTTP_REFERER'])) {
            $pageUrl = esc_url_raw(wp_unslash($_SERVER['HTTP_REFERER']));
        }

        // Extract tracking parameters.
        $trackingParams = [
            'utm_source'   => '',
            'utm_medium'   => '',
            'utm_campaign' => '',
            'utm_term'     => '',
            'utm_content'  => '',
        ];

        if (!empty($customParamsString)) {
            $customKeys = array_map('trim', explode(',', $customParamsString));
            foreach ($customKeys as $key) {
                $parts = array_map('trim', explode('|', $key));
                $paramName = $parts[0];
                if (!empty($paramName)) {
                    $trackingParams[$paramName] = '';
                }
            }
        }

        // 1. Try referrer URL query string
        if (!empty($pageUrl)) {
            $queryString = wp_parse_url($pageUrl, PHP_URL_QUERY);
            if (!empty($queryString)) {
                wp_parse_str($queryString, $parsedQuery);
                foreach (array_keys($trackingParams) as $key) {
                    if (!empty($parsedQuery[$key])) {
                        $trackingParams[$key] = sanitize_text_field($parsedQuery[$key]);
                    }
                }
            }
        }

        // 2. Fallback to GET, POST, or COOKIE
        foreach (array_keys($trackingParams) as $key) {
            if (empty($trackingParams[$key])) {
                if (isset($_GET[$key])) {
                    $trackingParams[$key] = sanitize_text_field(wp_unslash($_GET[$key]));
                } elseif (isset($_POST[$key])) {
                    $trackingParams[$key] = sanitize_text_field(wp_unslash($_POST[$key]));
                } elseif (isset($_COOKIE['oneclickformsync_' . $key])) {
                    $trackingParams[$key] = sanitize_text_field(wp_unslash($_COOKIE['oneclickformsync_' . $key]));
                } elseif (isset($_COOKIE[$key])) {
                    $trackingParams[$key] = sanitize_text_field(wp_unslash($_COOKIE[$key]));
                }
            }
        }

        $metadata = [
            'user_ip' => sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? ''),
        ];
        foreach ($trackingParams as $key => $val) {
            $metadata[$key] = $val;
        }

        return new NormalizedSubmission([
            'provider_id'     => 'wpforms',
            'form_id'         => $formId,
            'form_name'       => $formName,
            'submission_id'   => 'oneclickformsync_wpf_' . uniqid('', true),
            'submission_date' => current_time('Y-m-d'),
            'submission_time' => current_time('H:i:s'),
            'page_url'        => $pageUrl,
            'user_id'         => $userId,
            'user_email'      => $userEmail,
            'fields'          => $fields,
            'metadata'        => $metadata,
        ]);
    }
}

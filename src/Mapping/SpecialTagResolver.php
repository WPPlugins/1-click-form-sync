<?php
declare(strict_types=1);


namespace OneClickFormSync\Mapping;

if (!defined('ABSPATH')) {
    exit;
}

use OneClickFormSync\Forms\DTO\NormalizedSubmission;

/**
 * Resolves special dynamic tags (e.g. {submission_id}, {page_url}) into actual values.
 */
class SpecialTagResolver
{
    /**
     * Resolve tags inside a string template using a normalized submission.
     *
     * @param string $template
     * @param NormalizedSubmission $submission
     * @return string Resolved string.
     */
    public function resolve(string $template, NormalizedSubmission $submission): string
    {
        $tags = [
            '{submission_id}'   => $submission->getSubmissionId(),
            '{submission_date}' => $submission->getSubmissionDate(),
            '{date}'            => $submission->getSubmissionDate(),
            '{submission_time}' => $submission->getSubmissionTime(),
            '{form_id}'         => $submission->getFormId(),
            '{form_name}'       => $submission->getFormName(),
            '{page_url}'        => $submission->getPageUrl(),
            '{site_url}'        => site_url(),
            '{user_id}'         => (string)$submission->getUserId(),
            '{user_email}'      => $submission->getUserEmail(),
            '{utm_source}'      => $submission->getUtmSource(),
            '{utm_medium}'      => $submission->getUtmMedium(),
            '{utm_campaign}'    => $submission->getUtmCampaign(),
            '{utm_term}'        => $submission->getUtmTerm(),
            '{utm_content}'     => $submission->getUtmContent(),
        ];

        foreach ($submission->getMetadata() as $key => $value) {
            if (is_scalar($value)) {
                $tags['{' . $key . '}'] = (string)$value;
            }
        }

        return str_ireplace(array_keys($tags), array_values($tags), $template);
    }
}

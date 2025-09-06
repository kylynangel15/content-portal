<?php

return [
    'internal-server-error' => 'Something went wrong.',

    'publications' => [
        'not-found' => 'Document not found.',
        'update-number-forbidden' => 'The publication number can only be updated for drafted documents.',

        'only-documents-are-favoritable' => 'Only documents can be marked as favorites.',
        'parsing-failed' => 'Document is unavailable due to parsing issue.',

        'versions' => [
            'no-current-version' => 'No current version found for the document.',
            'already-exists' => 'The revision already exists for this document.',
        ],

        'download' => [
            'no-latest-rendition-or-package' => 'No rendition package found for the document.',
            'file-not-found' => 'The requested file could not be found.',
        ]
    ],

    'access-requests' => [
        'invalid' => "Your access request decision is invalid. Please try again.",
        'already-processed' => "User's access request has already been approved or rejected.",
    ],

    'invites' => [
        'invalid-token' => 'Invite Token does not exists.',
        'expired-token' => 'The invitation token has expired.'
    ],

    'associated-publications' => [
        'self-association' => "A document cannot be associated with itself.",
    ],

    'collection-covers' => [
        'limit-reached' => 'The maximum number of collection covers allowed is 6. Please remove existing covers before adding new ones.',
    ],

    'invalid-sync-action' => "Invalid action :action. Allowed actions are: :actions.",

    'invalid-publication-status' => "Invalid document status :status. Allowed statuses are: :statuses.",

    'account-setup' => [
        'invalid-token' => 'The token provided is invalid or has expired.',
        'expired-token' => 'Your invitation link has expired. Kindly request a new one to proceed.'
    ]
];
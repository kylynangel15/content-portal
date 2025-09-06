<?php

namespace App\Features\Publications\Actions;

use App\Features\Publications\Models\Publication;

class CreatePublicationAction 
{
    public function execute(array $payload)
    {
        $model = new Publication;

        /** 
         * The initial status of new publications is `processing` (table column default). 
         * Use the status user input to populate the status_after_parsing column then update the 
         * status column on HandlePublicationStatusAfterParsing once the parsing is done.
         *
         * Reference: https://app.clickup.com/t/86cz0kmrv
         */
        $payload['status_after_parsing'] = $payload['status'];
        unset($payload['status']);

        return (new UpdatePublicationAction)->execute($model, $payload);
    }
 
}
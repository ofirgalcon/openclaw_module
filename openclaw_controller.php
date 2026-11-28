<?php 

/**
 * openclaw class
 *
 * @package munkireport
 * @author 
 **/
class Openclaw_controller extends Module_controller
{
	    function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }
	
    /**
     * Get openclaw information for serial_number
     *
     * @param string $serial serial number
     **/
    public function get_data($serial_number = '')
    {
        $record = Openclaw_model::select('openclaw.*')
            ->whereSerialNumber($serial_number)
            ->filter()
            ->limit(1)
            ->first();

        jsonView($record ? $record->toArray() : []);
    }

    public function get_list($column = '')
    {
        // Same pattern as jamf_connect / homebrew: sanitize then whitelist (no raw column from URL)
        $column = preg_replace("/[^A-Za-z0-9_\-]+/", '', $column);

        $allowed_columns = [
            'summary',
            'platform',
            'app',
            'cli',
            'cli_version',
            'state_dir',
            'config',
            'gateway_service',
            'gateway_port',
            'docker_container',
            'docker_image',
        ];

        if (empty($column) || ! in_array($column, $allowed_columns, true)) {
            jsonView([]);
            return;
        }

        jsonView(
            Openclaw_model::selectRaw("$column AS label, count(*) AS count")
                ->filter()
                ->groupBy($column)
                ->orderBy('count', 'desc')
                ->get()
                ->toArray()
        );
    }
} 

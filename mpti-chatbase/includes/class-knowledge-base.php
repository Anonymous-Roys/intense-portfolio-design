<?php
/**
 * Knowledge base management
 */

class MPTI_Knowledge_Base {
    
    private $backend_url;
    
    public function __construct() {
        $this->backend_url = get_option('mpti_chatbase_backend_url');
    }
    
    public function upload_document($file_path, $document_type = 'general') {
        if (empty($this->backend_url)) {
            return ['success' => false, 'message' => 'Backend not configured'];
        }
        
        if (!file_exists($file_path)) {
            return ['success' => false, 'message' => 'File not found'];
        }
        
        $response = wp_remote_post($this->backend_url . '/knowledge/add', [
            'body' => [
                'file' => new CURLFile($file_path),
                'type' => $document_type
            ],
            'timeout' => 60
        ]);
        
        if (is_wp_error($response)) {
            return ['success' => false, 'message' => $response->get_error_message()];
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        return [
            'success' => true,
            'message' => $data['message'] ?? 'Document uploaded successfully',
            'chunks' => $data['chunks'] ?? 0
        ];
    }
    
    public function search($query, $limit = 5) {
        if (empty($this->backend_url)) {
            return ['success' => false, 'results' => []];
        }
        
        $response = wp_remote_post($this->backend_url . '/knowledge/search', [
            'body' => json_encode(['query' => $query, 'n_results' => $limit]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15
        ]);
        
        if (is_wp_error($response)) {
            return ['success' => false, 'results' => []];
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        return [
            'success' => true,
            'results' => $data['results'] ?? [],
            'distances' => $data['distances'] ?? []
        ];
    }
    
    public function get_document_stats() {
        // This would typically call a backend endpoint to get stats
        // For now, return mock data
        return [
            'total_documents' => 0,
            'total_chunks' => 0,
            'last_updated' => null
        ];
    }
}
?>
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Company_model extends CI_Model {

    // Get company details
    public function get_details() {
        $data = $this->data;

        // Validate if the supplier exists
        $query = $this->db->query("SELECT * FROM db_company ORDER BY id ASC LIMIT 1");
        if ($query->num_rows() == 0) {
            show_404();
            exit;
        } else {
            $query = $query->row();
            $data['q_id'] = $query->id;
            $data['company_name'] = $query->company_name;
            $data['website'] = $query->company_website;
            $data['mobile'] = $query->mobile;
            $data['phone'] = $query->phone;
            $data['email'] = $query->email;
            $data['country'] = $query->country;
            $data['state'] = $query->state;
            $data['city'] = $query->city;
            $data['postcode'] = $query->postcode;
            $data['address'] = $query->address;
            $data['gstin'] = $query->gst_no;
            $data['vat'] = $query->vat_no;
            $data['website'] = $query->website;
            $data['pan'] = $query->pan_no;
            $data['bank_details'] = $query->bank_details;
            $data['upi_id'] = $query->upi_id;
            $data['company_logo'] = !empty($query->company_logo) ? $query->company_logo : base_url('theme/images/no_image2.png');
            $data['upi_code'] = !empty($query->upi_code) ? base_url('uploads/upi/' . $query->upi_code) : base_url('theme/images/no_image2.png');
            $data['signature'] = !empty($query->signature) ? $query->signature : base_url('theme/images/noimage.png');
            $data['show_signature'] = $query->show_signature;

            return $data;
        }
    }

    // Update company details
    public function update_company() {
        // Filtering XSS and HTML escape from user inputs
        extract($this->security->xss_clean(html_escape(array_merge($this->data, $_POST))));

        // Initialize upload configurations
        $upload_configs = [
            'company_logo' => [
                'upload_path' => './uploads/company/',
                'allowed_types' => 'gif|jpg|png',
                'max_size' => 1024,
                'max_width' => 1000,
                'max_height' => 1000,
            ],
            'upi_code' => [
                'upload_path' => './uploads/upi/',
                'allowed_types' => 'gif|jpg|png',
                'max_size' => 1024,
                'max_width' => 1000,
                'max_height' => 1000,
            ],
            'signature' => [
                'upload_path' => './uploads/signature/',
                'allowed_types' => 'gif|jpg|jpeg|png',
                'max_size' => 1000,
                'max_width' => 1000,
                'max_height' => 1000,
            ]
        ];

        // Load upload library
        $this->load->library('upload');

        // Initialize variables for uploaded files
        $uploaded_files = [];

        // Process each file upload
        foreach ($upload_configs as $field => $config) {
            $this->upload->initialize($config);

            if (!empty($_FILES[$field]['name'])) {
                if (!$this->upload->do_upload($field)) {
                    return $this->upload->display_errors(); // Return error message
                } else {
                    $uploaded_files[$field] = $this->upload->data('file_name');
                }
            }
        }

        // Prepare data for database update
        $data = [
            'company_name' => $company_name,
            'mobile' => $mobile,
            'phone' => $phone,
            'email' => $email,
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'postcode' => $postcode,
            'address' => $address,
            'gst_no' => $gstin,
            'vat_no' => $vat,
            'website' => $website,
            'pan_no' => $pan,
            'bank_details' => $bank_details,
            'upi_id' => $upi_id,
            'show_signature' => isset($show_signature) ? 1 : 0,
        ];

        // Add uploaded files to data array
        foreach ($uploaded_files as $field => $file_name) {
            $data[$field] = $file_name;
        }

        // Update database
        $this->db->where('id', $q_id);
        if ($this->db->update('db_company', $data)) {
            return "success";
        } else {
            return "failed: " . $this->db->error()['message'];
        }
    }
}
?>









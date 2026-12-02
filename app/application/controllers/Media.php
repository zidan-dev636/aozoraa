<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Media extends CI_Controller {
 public function image() {
  $path = (string) $this->input->get('path');
  if (!(getenv('VERCEL') || getenv('AOZORA_DATABASE_URL')) || !preg_match('~^(?:[a-zA-Z0-9_-]+/)*cloud_[a-f0-9]{32}\.(?:jpg|png|gif|webp)$~D',$path)) show_404();
  $row = $this->db->get_where('aozora_media',array('path'=>$path))->row();
  if (!$row) show_404();
  $this->output->set_content_type($row->mime)->set_header('Cache-Control: public, max-age=31536000, immutable')->set_header('X-Content-Type-Options: nosniff')->set_output(base64_decode($row->payload));
 }
}

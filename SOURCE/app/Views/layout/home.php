<?php
if (!isset($content) || !is_string($content)) {
    throw new InvalidArgumentException('The home layout requires a valid content view.');
}

$this->view('layout/header');
$this->view($content, $sub ?? []);
$this->view('layout/footer');
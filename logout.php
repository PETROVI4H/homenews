<?php
session_start();
require 'db.php';
session_destroy();
redirect('index.php');

<?php
// Apache opens index.php before index.html when the project folder is visited.
// Serve the real storefront homepage so visitors always land on the frontend.
readfile(__DIR__ . "/index.html");

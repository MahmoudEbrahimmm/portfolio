<?php

// Forward /dashboard directory requests to the dashboard index route
header('Location: /index', true, 302);
exit;

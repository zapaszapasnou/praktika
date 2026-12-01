<?php

return [
    // GET /api/v1/events: true => only events with date >= today, false => all events (sorted by date).
    'only_upcoming' => (bool) env('API_ONLY_UPCOMING', false),
];

<?php
/**
 * TASNAFI brand icon helpers: crisp inline SVG flags and social marks.
 */
if (!defined('ABSPATH')) { exit; }

function tasnafi_country_flag_svg($country) {
    $flags = array(
        'us' => '<svg viewBox="0 0 24 16" role="img" aria-label="United States flag"><rect width="24" height="16" fill="#fff"/><path fill="#B22234" d="M0 0h24v1.23H0zm0 2.46h24v1.23H0zm0 2.46h24v1.23H0zm0 2.46h24v1.23H0zm0 2.46h24v1.23H0zm0 2.46h24v1.23H0zm0 2.46h24V16H0z"/><rect width="10.5" height="8.62" fill="#3C3B6E"/><g fill="#fff"><circle cx="1.7" cy="1.5" r=".45"/><circle cx="4" cy="1.5" r=".45"/><circle cx="6.3" cy="1.5" r=".45"/><circle cx="8.6" cy="1.5" r=".45"/><circle cx="2.8" cy="3.5" r=".45"/><circle cx="5.1" cy="3.5" r=".45"/><circle cx="7.4" cy="3.5" r=".45"/><circle cx="1.7" cy="5.5" r=".45"/><circle cx="4" cy="5.5" r=".45"/><circle cx="6.3" cy="5.5" r=".45"/><circle cx="8.6" cy="5.5" r=".45"/><circle cx="2.8" cy="7.5" r=".45"/><circle cx="5.1" cy="7.5" r=".45"/><circle cx="7.4" cy="7.5" r=".45"/></g></svg>',
        'uk' => '<svg viewBox="0 0 24 16" role="img" aria-label="United Kingdom flag"><rect width="24" height="16" fill="#012169"/><path d="M0 0 24 16M24 0 0 16" stroke="#fff" stroke-width="4"/><path d="M0 0 24 16M24 0 0 16" stroke="#C8102E" stroke-width="1.5"/><path d="M12 0v16M0 8h24" stroke="#fff" stroke-width="6"/><path d="M12 0v16M0 8h24" stroke="#C8102E" stroke-width="3"/></svg>',
        'ca' => '<svg viewBox="0 0 24 16" role="img" aria-label="Canada flag"><rect width="24" height="16" fill="#fff"/><path fill="#D80621" d="M0 0h6v16H0zM18 0h6v16h-6z"/><path fill="#D80621" d="m12 2 1.2 3 2-.8-.8 2.4 2.1 1.2-2.8.7.3 3.1-2-1.4-2 1.4.3-3.1-2.8-.7 2.1-1.2-.8-2.4 2 .8z"/></svg>',
        'au' => '<svg viewBox="0 0 24 16" role="img" aria-label="Australia flag"><rect width="24" height="16" fill="#00008B"/><path d="M0 0 12 8M12 0 0 8" stroke="#fff" stroke-width="2.2"/><path d="M0 0 12 8M12 0 0 8" stroke="#C8102E" stroke-width=".9"/><path d="M6 0v8M0 4h12" stroke="#fff" stroke-width="3"/><path d="M6 0v8M0 4h12" stroke="#C8102E" stroke-width="1.3"/><g fill="#fff"><path d="m17 2 .45 1.1 1.1-.45-.45 1.1 1.1.45-1.1.45.45 1.1-1.1-.45-.45 1.1-.45-1.1-1.1.45.45-1.1-1.1-.45 1.1-.45-.45-1.1 1.1.45z"/><circle cx="19.5" cy="11.5" r=".8"/><circle cx="15.5" cy="11" r=".65"/><circle cx="21" cy="7.5" r=".6"/></g></svg>'
    );
    return $flags[$country] ?? '<svg viewBox="0 0 24 16" role="img" aria-label="Country flag"><rect width="24" height="16" rx="2" fill="#e5e7eb"/><circle cx="12" cy="8" r="5" fill="#94a3b8"/></svg>';
}

function tasnafi_social_icon_svg($network) {
    $icons = array(
        'facebook' => '<path fill="currentColor" d="M13.4 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2H7.2V13H10v8z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.6" cy="6.6" r="1.2" fill="currentColor"/>',
        'tiktok' => '<path fill="currentColor" d="M14.2 3h3c.2 1.8 1.2 3.2 3.3 3.8v3.1a9 9 0 0 1-3.3-1.1v6.3a6.1 6.1 0 1 1-6.1-6.1c.4 0 .8 0 1.2.1v3.2a3 3 0 1 0 1.9 2.8z"/>',
        'youtube' => '<path fill="currentColor" d="M23 7.1a3 3 0 0 0-2.1-2.1C19 4.5 12 4.5 12 4.5s-7 0-8.9.5A3 3 0 0 0 1 7.1 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.9A3 3 0 0 0 3.1 19c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.9 31 31 0 0 0-.5-4.9ZM9.8 15.5v-7l6 3.5z"/>',
        'pinterest' => '<path fill="currentColor" d="M12 2a10 10 0 0 0-3.6 19.3c0-.8 0-1.8.2-2.7l1.3-5.5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.9-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.2-.9 3.5-.3 1 .5 1.8 1.5 1.8 1.8 0 3-2.3 3-5 0-2.1-1.4-3.7-4-3.7-2.9 0-4.7 2.2-4.7 4.6 0 .8.2 1.5.7 2 .2.2.2.3.1.6l-.2.8c-.1.3-.3.4-.6.3-1.3-.5-1.9-1.9-1.9-3.5 0-2.6 2.2-5.8 6.7-5.8 3.6 0 6 2.6 6 5.4 0 3.7-2.1 6.5-5.2 6.5-1 0-2-.6-2.3-1.2l-.7 2.8c-.2 1-.8 1.9-1.2 2.6A10 10 0 1 0 12 2Z"/>',
        'x' => '<path fill="currentColor" d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.7 5.6 22H2.4l7.3-8.4L1.8 2h6.4l4.5 6.7zm-1.1 18h1.7L7.3 3.9H5.5z"/>',
        'linkedin' => '<path fill="currentColor" d="M5.2 3a2.2 2.2 0 1 1 0 4.4 2.2 2.2 0 0 1 0-4.4ZM3.3 9h3.8v12H3.3zm6.1 0H13v1.6h.1A4.1 4.1 0 0 1 16.8 8c4 0 4.7 2.6 4.7 6v7h-3.8v-6.2c0-1.5 0-3.4-2.1-3.4s-2.4 1.6-2.4 3.3V21H9.4z"/>',
        'snapchat' => '<path fill="currentColor" d="M12 2.2c-2.5 0-4.1 1.9-4.1 4.8 0 .8.1 1.7.2 2.4-.4.3-1.1.4-1.6.1-.3-.2-.7-.1-.9.2-.2.4 0 .8.4 1 1 .5 1.6 1.3 1.5 2.2-.1 1.5-1.5 2.5-3.1 3-.4.1-.6.5-.5.8.1.3.4.5.8.5 1.3-.1 2.1.4 2.5 1.2.2.4.6.6 1 .4.8-.3 1.9-.4 3.8.8 1.9-1.2 3-.1 3.8-.8.4.2.8 0 1-.4.4-.8 1.2-1.3 2.5-1.2.4 0 .7-.2.8-.5.1-.3-.1-.7-.5-.8-1.6-.5-3-1.5-3.1-3-.1-.9.5-1.7 1.5-2.2.4-.2.6-.6.4-1-.2-.3-.6-.4-.9-.2-.5.3-1.2.2-1.6-.1.1-.7.2-1.6.2-2.4 0-2.9-1.6-4.8-4.1-4.8Z"/>',
        'whatsapp' => '<path fill="currentColor" d="M12 2a9.8 9.8 0 0 0-8.4 14.8L2.3 22l5.3-1.3A9.9 9.9 0 1 0 12 2Zm0 17.8a8 8 0 0 1-4.1-1.1l-.3-.2-3.1.8.8-3-.2-.3A8 8 0 1 1 12 19.8Zm4.4-6c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8.9-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-1.9-1.2 7.2 7.2 0 0 1-1.3-1.6c-.1-.2 0-.3.1-.4l.4-.5c.1-.1.2-.3.2-.4.1-.2 0-.3 0-.5l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.2.9 2.4c.1.2 1.6 2.5 3.8 3.4 1.4.6 2 .7 2.7.6.4-.1 1.4-.6 1.6-1.1.2-.5.2-1 .1-1.1-.1-.2-.3-.2-.5-.3Z"/>',
        'telegram' => '<path fill="currentColor" d="M21.8 4.2 18.5 20c-.2 1.1-.8 1.3-1.7.8l-4.7-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.8 8.8-8c.4-.3-.1-.5-.6-.2L6.4 14l-4.6-1.4c-1-.3-1-1 .2-1.5L20 4.3c.8-.3 1.9.2 1.8-.1Z"/>'
    );
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">'.($icons[$network] ?? '').'</svg>';
}

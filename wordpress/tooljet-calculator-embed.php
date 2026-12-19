<?php
/**
 * Plugin Name: ToolJet Calculator Embed (MVP scaffold)
 * Description: Embed ToolJet Hub calculators by shortcode. No account, no API key.
 * Version: 0.1.0
 * License: MIT
 */
if (!defined('ABSPATH')) exit;
// Allowlist grows with the /embed/ endpoint rollout; exact registry slugs only.
function tooljet_embed_allowed_slugs() {
    return ['roas-calculator','break-even-roas-calculator','cpm-cpc-ctr-calculator','cpa-cpl-calculator','ad-budget-planner-calculator'];
}
function tooljet_calculator_shortcode($atts) {
    $atts = shortcode_atts(['slug' => ''], $atts, 'tooljet_calculator');
    $slug = sanitize_title($atts['slug']);
    if (!in_array($slug, tooljet_embed_allowed_slugs(), true)) return '';
    $src = 'https://tooljethub.com/embed/' . $slug . '/';
    return '<iframe src="' . esc_url($src) . '" title="' . esc_attr(ucwords(str_replace('-', ' ', $slug))) . '" loading="lazy" style="width:100%;border:0;min-height:520px"></iframe>';
}
add_shortcode('tooljet_calculator', 'tooljet_calculator_shortcode');

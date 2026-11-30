<?php
/**
 * Shared head assets for Tailwind-based page templates.
 *
 * Include this inside <head> after <title>.
 * Outputs: Tailwind CDN, Google Fonts, Material Symbols, Tailwind config, shared CSS, wp_head().
 *
 * @package Viajes_EcoCristal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&amp;family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
	tailwind.config = {
		darkMode: "class",
		theme: {
			extend: {
				"colors": {
					"tertiary-fixed": "#d4e3ff",
					"on-primary": "#ffffff",
					"outline-variant": "#e1bebd",
					"tertiary-fixed-dim": "#a4c9ff",
					"surface": "#fef9f0",
					"on-secondary-fixed-variant": "#23501e",
					"on-surface": "#1d1c16",
					"surface-tint": "#b22836",
					"on-error-container": "#93000a",
					"tertiary": "#004177",
					"surface-container-lowest": "#ffffff",
					"on-tertiary-fixed": "#001c39",
					"primary-fixed": "#ffdad9",
					"inverse-on-surface": "#f5f0e7",
					"surface-container-highest": "#e7e2d9",
					"tertiary-container": "#00589f",
					"error-container": "#ffdad6",
					"on-tertiary-container": "#afcfff",
					"on-secondary-fixed": "#002201",
					"surface-container": "#f2ede4",
					"surface-variant": "#e7e2d9",
					"secondary-fixed-dim": "#a1d494",
					"outline": "#8d706f",
					"primary": "#86001c",
					"inverse-surface": "#32302a",
					"on-background": "#1d1c16",
					"background": "#fef9f0",
					"surface-container-high": "#ece8df",
					"surface-container-low": "#f8f3ea",
					"on-secondary": "#ffffff",
					"primary-fixed-dim": "#ffb3b2",
					"inverse-primary": "#ffb3b2",
					"secondary-container": "#b9eeab",
					"secondary": "#3b6934",
					"on-primary-container": "#ffbdbc",
					"on-primary-fixed-variant": "#900921",
					"on-secondary-container": "#3f6d38",
					"primary-container": "#a82030",
					"surface-bright": "#fef9f0",
					"error": "#ba1a1a",
					"on-primary-fixed": "#410008",
					"surface-dim": "#ded9d1",
					"on-tertiary": "#ffffff",
					"secondary-fixed": "#bcf0ae",
					"on-surface-variant": "#594140",
					"on-error": "#ffffff",
					"on-tertiary-fixed-variant": "#004883",
					"on-primary-fixed-variant": "#900921"
				},
				"borderRadius": {
					"DEFAULT": "0.25rem",
					"lg": "0.5rem",
					"xl": "0.75rem",
					"full": "9999px"
				},
				"spacing": {
					"margin-mobile": "16px",
					"container-max": "1280px",
					"gutter": "24px",
					"unit": "8px",
					"section-gap": "120px",
					"margin-desktop": "64px"
				},
				"fontFamily": {
					"headline-md": ["EB Garamond"],
					"label-md": ["Plus Jakarta Sans"],
					"headline-lg-mobile": ["EB Garamond"],
					"body-md": ["Plus Jakarta Sans"],
					"headline-sm": ["EB Garamond"],
					"headline-lg": ["EB Garamond"],
					"headline-xl": ["EB Garamond"],
					"body-lg": ["Plus Jakarta Sans"]
				},
				"fontSize": {
					"headline-md": ["32px", { "lineHeight": "40px", "fontWeight": "500" }],
					"label-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600" }],
					"headline-lg-mobile": ["36px", { "lineHeight": "44px", "fontWeight": "500" }],
					"body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
					"headline-sm": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
					"headline-lg": ["48px", { "lineHeight": "56px", "fontWeight": "500" }],
					"headline-xl": ["64px", { "lineHeight": "72px", "letterSpacing": "-0.02em", "fontWeight": "500" }],
					"body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }]
				}
			}
		}
	}
</script>
<style>
	.material-symbols-outlined {
		font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
	}
	.material-symbols-outlined.fill {
		font-variation-settings: 'FILL' 1;
	}
	.parallax-bg {
		background-attachment: fixed;
		background-position: center;
		background-repeat: no-repeat;
		background-size: cover;
	}
	.fluid-divider {
		position: absolute;
		bottom: 0;
		left: 0;
		width: 100%;
		overflow: hidden;
		line-height: 0;
		transform: rotate(180deg);
	}
	.fluid-divider svg {
		position: relative;
		display: block;
		width: calc(100% + 1.3px);
		height: 60px;
	}
	.fluid-divider .shape-fill {
		fill: #fef9f0; /* surface color */
	}
	.no-scrollbar {
		-ms-overflow-style: none;
		scrollbar-width: none;
	}
	.no-scrollbar::-webkit-scrollbar {
		display: none;
	}
	.soft-shadow {
		box-shadow: 0px 10px 30px rgba(134, 0, 28, 0.04);
	}
</style>

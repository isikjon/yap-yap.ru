<?php
defined('_ASTEXE_') or die('No access');

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

//Для работы с пользователем
require_once( $_SERVER['DOCUMENT_ROOT']."/content/users/dp_user.php" );
$user_session = DP_User::getUserSession();

//Переменные для подстановки в input модулей поисковых строк
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/docpart/search_strs_for_inputs.php");
//Для работы с пользователем
require_once($_SERVER["DOCUMENT_ROOT"]."/content/users/dp_user.php");

// Получаем информацию об офисе
$customer_office_info = array();
require_once($_SERVER["DOCUMENT_ROOT"]."/content/shop/order_process/get_customer_offices.php");
if($customer_offices[0] > 0){
	$customer_office_query = $db_link->prepare('SELECT * FROM `shop_offices` WHERE `id` = ?;');
	$customer_office_query->execute(array($customer_offices[0]));
	$customer_office_info = $customer_office_query->fetch(PDO::FETCH_ASSOC);
}

$ws_uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
$ws_uri_protocol = 'https://';
$ws_uri_canonical = $ws_uri_protocol . $_SERVER['HTTP_HOST'] . $ws_uri_parts[0];
$ws_path_canonical = $ws_uri_parts[0];
$ws_param_pref = '?';
if(isset($_REQUEST['page']) && !empty($_REQUEST['page']) && intval($_REQUEST['page']) > 1){
	$ws_uri_canonical .= $ws_param_pref.'page='.intval($_REQUEST['page']);
	$ws_param_pref = '&';
	$DP_Content->title_tag .= ' → Страница '.intval($_REQUEST['page']);
}

//Получаем данные по валюте магазина
$stmt = $db_link->prepare('SELECT * FROM `shop_currencies` WHERE `iso_code` = :iso_code;');
$stmt->bindValue(':iso_code', $DP_Config->shop_currency);
$stmt->execute();
$currency_record = $stmt->fetch(PDO::FETCH_ASSOC);
$currency_sign = $currency_record["sign"];
//Строка для обозначения валюты
if($DP_Config->currency_show_mode == "no")
{
	$currency_indicator = "";
}
else if($DP_Config->currency_show_mode == "sign_before" || $DP_Config->currency_show_mode == "sign_after")
{
	$currency_indicator = $currency_sign;
}
else
{
	$currency_indicator = $currency_record["caption_short"];
}

$mainContent_container_class = 'container';
if(isset($DP_Template->data_value->template_mainContent_fluid) && $DP_Template->data_value->template_mainContent_fluid == 1) {
	$mainContent_container_class = 'container-fluid';
}

?>
<!DOCTYPE html>
<html>
<head>
	<base href="/templates/nero/"/>


	<meta charset="UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1"/>
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no"/>

	<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="0" />
	<style type="text/css" data-vite-dev-id="/Users/alexey/Documents/GitHub/YAP_Front/src/App/styles/index.scss">html {
  scroll-behavior: smooth;
  -webkit-user-select: none;
     -moz-user-select: none;
          user-select: none;
}

html,
body {
  width: 100%;
  min-height: 100%;
  padding: 0;
  margin: 0;
  overflow-x: hidden;
}

body {
  font-family: Lato, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
  --tw-text-opacity: 1;
  color: rgb(28 28 28 / var(--tw-text-opacity, 1));
}

#app {
  display: grid;
  min-height: 100vh;
  grid-template-rows: auto 1fr auto;
}

* {
  margin: 0px;
  padding: 0px;
}

a {
  cursor: pointer;
}

.title {
  font-weight: 700;
  font-size: clamp(25px,20px + 1.56vw,50px)/* fluid type from 25px at 320px to 50px at 1920px */;
  line-height: clamp(30px,8.57px + 6.7vw,60px)/* fluid from 30px at 320px to 60px at 768px */;
}

.text {
  font-size: clamp(12px,9.14px + 0.89vw,16px)/* fluid type from 12px at 320px to 16px at 768px */;
  line-height: clamp(14px,10.43px + 1.12vw,19px)/* fluid from 14px at 320px to 19px at 768px */;
}

.text-small {
  font-size: clamp(10px,7.14px + 0.89vw,14px)/* fluid type from 10px at 320px to 14px at 768px */;
  line-height: clamp(12px,9.14px + 0.89vw,16px)/* fluid from 12px at 320px to 16px at 768px */;
}

.text-big {
  font-size: clamp(16px,11.71px + 1.34vw,22px)/* fluid type from 16px at 320px to 22px at 768px */;
  line-height: clamp(19px,14.71px + 1.34vw,25px)/* fluid from 19px at 320px to 25px at 768px */;
}

.custom-scroll::-webkit-scrollbar {
  height: 3px;
  width: 3px;
  border-radius: 9999px;
  --tw-bg-opacity: 1;
  background-color: rgb(242 242 242 / var(--tw-bg-opacity, 1));
}

.custom-scroll::-webkit-scrollbar-thumb {
  height: 3px;
  width: 3px;
  cursor: pointer;
  border-radius: 9999px;
  --tw-bg-opacity: 1;
  background-color: rgb(10 73 188 / var(--tw-bg-opacity, 1));
}

.custom-scroll-wide::-webkit-scrollbar {
  width: 14px;
  background-color: #e7e7e7;
  border-radius: 10px;
}

.custom-scroll-wide::-webkit-scrollbar-thumb {
  height: 20px;
  max-height: 40px;
  box-shadow: inset 0 0 10px 10px #b91372;
  border: solid 2px transparent;
  border-radius: 10px;
  cursor: pointer;
}

input[type=checkbox] {
  display: none;
}

input[type=number]::-webkit-outer-spin-button, input[type=number]::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input:-webkit-autofill,
textarea:-webkit-autofill {
  transition-delay: 1000s;
}

.x-ident {
  margin-left: auto;
  margin-right: auto;
  width: 100%;
  max-width: 1920px;
  padding-left: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
  padding-right: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
}

@media (min-width: 768px) {

  .x-ident {
    padding-left: clamp(24px,-73.61px + 12.71vw,100px)/* fluid from 24px at 768px to 100px at 1366px */;
    padding-right: clamp(24px,-73.61px + 12.71vw,100px)/* fluid from 24px at 768px to 100px at 1366px */;
  }
}

@media (min-width: 1366px) {

  .x-ident {
    padding-left: clamp(100px,-23.29px + 9.03vw,150px)/* fluid from 100px at 1366px to 150px at 1920px */;
    padding-right: clamp(100px,-23.29px + 9.03vw,150px)/* fluid from 100px at 1366px to 150px at 1920px */;
  }
}

.no-scroll::-webkit-scrollbar {
  display: none;
}

@font-face {
  font-family: "Lato";
  src: url("/fonts/Lato-Regular.woff2") format("woff2"), url("/fonts/Lato-Regular.woff") format("woff");
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}

@font-face {
  font-family: "Lato";
  src: url("/fonts/Lato-Bold.woff2") format("woff2"), url("/fonts/Lato-Bold.woff") format("woff");
  font-weight: 900;
  font-style: normal;
  font-display: swap;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-right-enter-active,
.slide-right-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.slide-right-enter-from,
.slide-right-leave-to {
  opacity: 0;
  transform: translateX(100%);
}

*, ::before, ::after {
  --tw-border-spacing-x: 0;
  --tw-border-spacing-y: 0;
  --tw-translate-x: 0;
  --tw-translate-y: 0;
  --tw-rotate: 0;
  --tw-skew-x: 0;
  --tw-skew-y: 0;
  --tw-scale-x: 1;
  --tw-scale-y: 1;
  --tw-pan-x:  ;
  --tw-pan-y:  ;
  --tw-pinch-zoom:  ;
  --tw-scroll-snap-strictness: proximity;
  --tw-gradient-from-position:  ;
  --tw-gradient-via-position:  ;
  --tw-gradient-to-position:  ;
  --tw-ordinal:  ;
  --tw-slashed-zero:  ;
  --tw-numeric-figure:  ;
  --tw-numeric-spacing:  ;
  --tw-numeric-fraction:  ;
  --tw-ring-inset:  ;
  --tw-ring-offset-width: 0px;
  --tw-ring-offset-color: #fff;
  --tw-ring-color: rgb(59 130 246 / 0.5);
  --tw-ring-offset-shadow: 0 0 #0000;
  --tw-ring-shadow: 0 0 #0000;
  --tw-shadow: 0 0 #0000;
  --tw-shadow-colored: 0 0 #0000;
  --tw-blur:  ;
  --tw-brightness:  ;
  --tw-contrast:  ;
  --tw-grayscale:  ;
  --tw-hue-rotate:  ;
  --tw-invert:  ;
  --tw-saturate:  ;
  --tw-sepia:  ;
  --tw-drop-shadow:  ;
  --tw-backdrop-blur:  ;
  --tw-backdrop-brightness:  ;
  --tw-backdrop-contrast:  ;
  --tw-backdrop-grayscale:  ;
  --tw-backdrop-hue-rotate:  ;
  --tw-backdrop-invert:  ;
  --tw-backdrop-opacity:  ;
  --tw-backdrop-saturate:  ;
  --tw-backdrop-sepia:  ;
  --tw-contain-size:  ;
  --tw-contain-layout:  ;
  --tw-contain-paint:  ;
  --tw-contain-style:  ;
}

::backdrop {
  --tw-border-spacing-x: 0;
  --tw-border-spacing-y: 0;
  --tw-translate-x: 0;
  --tw-translate-y: 0;
  --tw-rotate: 0;
  --tw-skew-x: 0;
  --tw-skew-y: 0;
  --tw-scale-x: 1;
  --tw-scale-y: 1;
  --tw-pan-x:  ;
  --tw-pan-y:  ;
  --tw-pinch-zoom:  ;
  --tw-scroll-snap-strictness: proximity;
  --tw-gradient-from-position:  ;
  --tw-gradient-via-position:  ;
  --tw-gradient-to-position:  ;
  --tw-ordinal:  ;
  --tw-slashed-zero:  ;
  --tw-numeric-figure:  ;
  --tw-numeric-spacing:  ;
  --tw-numeric-fraction:  ;
  --tw-ring-inset:  ;
  --tw-ring-offset-width: 0px;
  --tw-ring-offset-color: #fff;
  --tw-ring-color: rgb(59 130 246 / 0.5);
  --tw-ring-offset-shadow: 0 0 #0000;
  --tw-ring-shadow: 0 0 #0000;
  --tw-shadow: 0 0 #0000;
  --tw-shadow-colored: 0 0 #0000;
  --tw-blur:  ;
  --tw-brightness:  ;
  --tw-contrast:  ;
  --tw-grayscale:  ;
  --tw-hue-rotate:  ;
  --tw-invert:  ;
  --tw-saturate:  ;
  --tw-sepia:  ;
  --tw-drop-shadow:  ;
  --tw-backdrop-blur:  ;
  --tw-backdrop-brightness:  ;
  --tw-backdrop-contrast:  ;
  --tw-backdrop-grayscale:  ;
  --tw-backdrop-hue-rotate:  ;
  --tw-backdrop-invert:  ;
  --tw-backdrop-opacity:  ;
  --tw-backdrop-saturate:  ;
  --tw-backdrop-sepia:  ;
  --tw-contain-size:  ;
  --tw-contain-layout:  ;
  --tw-contain-paint:  ;
  --tw-contain-style:  ;
}

/*
! tailwindcss v3.4.17 | MIT License | https://tailwindcss.com
*/

/*
1. Prevent padding and border from affecting element width. (https://github.com/mozdevs/cssremedy/issues/4)
2. Allow adding a border to an element by just adding a border-width. (https://github.com/tailwindcss/tailwindcss/pull/116)
*/

*,
::before,
::after {
  box-sizing: border-box; /* 1 */
  border-width: 0; /* 2 */
  border-style: solid; /* 2 */
  border-color: currentColor; /* 2 */
}

::before,
::after {
  --tw-content: '';
}

/*
1. Use a consistent sensible line-height in all browsers.
2. Prevent adjustments of font size after orientation changes in iOS.
3. Use a more readable tab size.
4. Use the user's configured `sans` font-family by default.
5. Use the user's configured `sans` font-feature-settings by default.
6. Use the user's configured `sans` font-variation-settings by default.
7. Disable tap highlights on iOS
*/

html,
:host {
  line-height: 1.5; /* 1 */
  -webkit-text-size-adjust: 100%; /* 2 */
  -moz-tab-size: 4; /* 3 */
  -o-tab-size: 4;
     tab-size: 4; /* 3 */
  font-family: ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"; /* 4 */
  font-feature-settings: normal; /* 5 */
  font-variation-settings: normal; /* 6 */
  -webkit-tap-highlight-color: transparent; /* 7 */
}

/*
1. Remove the margin in all browsers.
2. Inherit line-height from `html` so users can set them as a class directly on the `html` element.
*/

body {
  margin: 0; /* 1 */
  line-height: inherit; /* 2 */
}

/*
1. Add the correct height in Firefox.
2. Correct the inheritance of border color in Firefox. (https://bugzilla.mozilla.org/show_bug.cgi?id=190655)
3. Ensure horizontal rules are visible by default.
*/

hr {
  height: 0; /* 1 */
  color: inherit; /* 2 */
  border-top-width: 1px; /* 3 */
}

/*
Add the correct text decoration in Chrome, Edge, and Safari.
*/

abbr:where([title]) {
  -webkit-text-decoration: underline dotted;
          text-decoration: underline dotted;
}

/*
Remove the default font size and weight for headings.
*/

h1,
h2,
h3,
h4,
h5,
h6 {
  font-size: inherit;
  font-weight: inherit;
}

/*
Reset links to optimize for opt-in styling instead of opt-out.
*/

a {
  color: inherit;
  text-decoration: inherit;
}

/*
Add the correct font weight in Edge and Safari.
*/

b,
strong {
  font-weight: bolder;
}

/*
1. Use the user's configured `mono` font-family by default.
2. Use the user's configured `mono` font-feature-settings by default.
3. Use the user's configured `mono` font-variation-settings by default.
4. Correct the odd `em` font sizing in all browsers.
*/

code,
kbd,
samp,
pre {
  font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; /* 1 */
  font-feature-settings: normal; /* 2 */
  font-variation-settings: normal; /* 3 */
  font-size: 1em; /* 4 */
}

/*
Add the correct font size in all browsers.
*/

small {
  font-size: 80%;
}

/*
Prevent `sub` and `sup` elements from affecting the line height in all browsers.
*/

sub,
sup {
  font-size: 75%;
  line-height: 0;
  position: relative;
  vertical-align: baseline;
}

sub {
  bottom: -0.25em;
}

sup {
  top: -0.5em;
}

/*
1. Remove text indentation from table contents in Chrome and Safari. (https://bugs.chromium.org/p/chromium/issues/detail?id=999088, https://bugs.webkit.org/show_bug.cgi?id=201297)
2. Correct table border color inheritance in all Chrome and Safari. (https://bugs.chromium.org/p/chromium/issues/detail?id=935729, https://bugs.webkit.org/show_bug.cgi?id=195016)
3. Remove gaps between table borders by default.
*/

table {
  text-indent: 0; /* 1 */
  border-color: inherit; /* 2 */
  border-collapse: collapse; /* 3 */
}

/*
1. Change the font styles in all browsers.
2. Remove the margin in Firefox and Safari.
3. Remove default padding in all browsers.
*/

button,
input,
optgroup,
select,
textarea {
  font-family: inherit; /* 1 */
  font-feature-settings: inherit; /* 1 */
  font-variation-settings: inherit; /* 1 */
  font-size: 100%; /* 1 */
  font-weight: inherit; /* 1 */
  line-height: inherit; /* 1 */
  letter-spacing: inherit; /* 1 */
  color: inherit; /* 1 */
  margin: 0; /* 2 */
  padding: 0; /* 3 */
}

/*
Remove the inheritance of text transform in Edge and Firefox.
*/

button,
select {
  text-transform: none;
}

/*
1. Correct the inability to style clickable types in iOS and Safari.
2. Remove default button styles.
*/

button,
input:where([type='button']),
input:where([type='reset']),
input:where([type='submit']) {
  -webkit-appearance: button; /* 1 */
  background-color: transparent; /* 2 */
  background-image: none; /* 2 */
}

/*
Use the modern Firefox focus style for all focusable elements.
*/

:-moz-focusring {
  outline: auto;
}

/*
Remove the additional `:invalid` styles in Firefox. (https://github.com/mozilla/gecko-dev/blob/2f9eacd9d3d995c937b4251a5557d95d494c9be1/layout/style/res/forms.css#L728-L737)
*/

:-moz-ui-invalid {
  box-shadow: none;
}

/*
Add the correct vertical alignment in Chrome and Firefox.
*/

progress {
  vertical-align: baseline;
}

/*
Correct the cursor style of increment and decrement buttons in Safari.
*/

::-webkit-inner-spin-button,
::-webkit-outer-spin-button {
  height: auto;
}

/*
1. Correct the odd appearance in Chrome and Safari.
2. Correct the outline style in Safari.
*/

[type='search'] {
  -webkit-appearance: textfield; /* 1 */
  outline-offset: -2px; /* 2 */
}

/*
Remove the inner padding in Chrome and Safari on macOS.
*/

::-webkit-search-decoration {
  -webkit-appearance: none;
}

/*
1. Correct the inability to style clickable types in iOS and Safari.
2. Change font properties to `inherit` in Safari.
*/

::-webkit-file-upload-button {
  -webkit-appearance: button; /* 1 */
  font: inherit; /* 2 */
}

/*
Add the correct display in Chrome and Safari.
*/

summary {
  display: list-item;
}

/*
Removes the default spacing and border for appropriate elements.
*/

blockquote,
dl,
dd,
h1,
h2,
h3,
h4,
h5,
h6,
hr,
figure,
p,
pre {
  margin: 0;
}

fieldset {
  margin: 0;
  padding: 0;
}

legend {
  padding: 0;
}

ol,
ul,
menu {
  list-style: none;
  margin: 0;
  padding: 0;
}

/*
Reset default styling for dialogs.
*/

dialog {
  padding: 0;
}

/*
Prevent resizing textareas horizontally by default.
*/

textarea {
  resize: vertical;
}

/*
1. Reset the default placeholder opacity in Firefox. (https://github.com/tailwindlabs/tailwindcss/issues/3300)
2. Set the default placeholder color to the user's configured gray 400 color.
*/

input::-moz-placeholder, textarea::-moz-placeholder {
  opacity: 1; /* 1 */
  color: #9ca3af; /* 2 */
}

input::placeholder,
textarea::placeholder {
  opacity: 1; /* 1 */
  color: #9ca3af; /* 2 */
}

/*
Set the default cursor for buttons.
*/

button,
[role="button"] {
  cursor: pointer;
}

/*
Make sure disabled buttons don't get the pointer cursor.
*/

:disabled {
  cursor: default;
}

/*
1. Make replaced elements `display: block` by default. (https://github.com/mozdevs/cssremedy/issues/14)
2. Add `vertical-align: middle` to align replaced elements more sensibly by default. (https://github.com/jensimmons/cssremedy/issues/14#issuecomment-634934210)
   This can trigger a poorly considered lint error in some tools but is included by design.
*/

img,
svg,
video,
canvas,
audio,
iframe,
embed,
object {
  display: block; /* 1 */
  vertical-align: middle; /* 2 */
}

/*
Constrain images and videos to the parent width and preserve their intrinsic aspect ratio. (https://github.com/mozdevs/cssremedy/issues/14)
*/

img,
video {
  max-width: 100%;
  height: auto;
}

/* Make elements with the HTML hidden attribute stay hidden by default */

[hidden]:where(:not([hidden="until-found"])) {
  display: none;
}

.pointer-events-none {
  pointer-events: none;
}

.static {
  position: static;
}

.absolute {
  position: absolute;
}

.relative {
  position: relative;
}

.-top-2 {
  top: -0.5rem;
}

.bottom-0 {
  bottom: 0px;
}

.bottom-\[-48px\] {
  bottom: -48px;
}

.bottom-full {
  bottom: 100%;
}

.left-0 {
  left: 0px;
}

.left-1\/2 {
  left: 50%;
}

.left-\[-48px\] {
  left: -48px;
}

.left-\[11px\] {
  left: 11px;
}

.left-\[150px\] {
  left: 150px;
}

.left-\[1px\] {
  left: 1px;
}

.left-\[265px\] {
  left: 265px;
}

.left-\[394px\] {
  left: 394px;
}

.left-\[3px\] {
  left: 3px;
}

.right-0 {
  right: 0px;
}

.right-\[-32px\] {
  right: -32px;
}

.top-0 {
  top: 0px;
}

.top-1\/2 {
  top: 50%;
}

.top-\[-32px\] {
  top: -32px;
}

.top-\[-51\.79px\] {
  top: -51.79px;
}

.top-full {
  top: 100%;
}

.z-0 {
  z-index: 0;
}

.z-10 {
  z-index: 10;
}

.z-20 {
  z-index: 20;
}

.z-\[-1\] {
  z-index: -1;
}

.z-\[1\] {
  z-index: 1;
}

.z-\[20\] {
  z-index: 20;
}

.z-\[2\] {
  z-index: 2;
}

.z-\[5\] {
  z-index: 5;
}

.order-2 {
  order: 2;
}

.order-3 {
  order: 3;
}

.m-0 {
  margin: 0px;
}

.m-\[-145px_50px_0_-20px\] {
  margin: -145px 50px 0 -20px;
}

.mx-\[-15px\] {
  margin-left: -15px;
  margin-right: -15px;
}

.mx-\[2px\] {
  margin-left: 2px;
  margin-right: 2px;
}

.mx-auto {
  margin-left: auto;
  margin-right: auto;
}

.my-4 {
  margin-top: 1rem;
  margin-bottom: 1rem;
}

.my-\[48px_0_64px_0\] {
  margin-top: 48px 0 64px 0;
  margin-bottom: 48px 0 64px 0;
}

.mb-10 {
  margin-bottom: 2.5rem;
}

.mb-2 {
  margin-bottom: 0.5rem;
}

.mb-4 {
  margin-bottom: 1rem;
}

.mb-\[10px\] {
  margin-bottom: 10px;
}

.mb-\[14px\] {
  margin-bottom: 14px;
}

.mb-\[15px\] {
  margin-bottom: 15px;
}

.mb-\[16px\] {
  margin-bottom: 16px;
}

.mb-\[17px\] {
  margin-bottom: 17px;
}

.mb-\[20px\] {
  margin-bottom: 20px;
}

.mb-\[23px\] {
  margin-bottom: 23px;
}

.mb-\[25px\] {
  margin-bottom: 25px;
}

.mb-\[32px\] {
  margin-bottom: 32px;
}

.mb-\[35px\] {
  margin-bottom: 35px;
}

.mb-\[55px\] {
  margin-bottom: 55px;
}

.ml-2 {
  margin-left: 0.5rem;
}

.ml-4 {
  margin-left: 1rem;
}

.ml-\[-15px\] {
  margin-left: -15px;
}

.ml-\[-20px\] {
  margin-left: -20px;
}

.ml-\[25px\] {
  margin-left: 25px;
}

.ml-auto {
  margin-left: auto;
}

.mr-\[-15px\] {
  margin-right: -15px;
}

.mr-\[15px\] {
  margin-right: 15px;
}

.mt-0 {
  margin-top: 0px;
}

.mt-10 {
  margin-top: 2.5rem;
}

.mt-2 {
  margin-top: 0.5rem;
}

.mt-5 {
  margin-top: 1.25rem;
}

.mt-6 {
  margin-top: 1.5rem;
}

.mt-\[0\.3em\] {
  margin-top: 0.3em;
}

.mt-\[13px\] {
  margin-top: 13px;
}

.mt-\[15px\] {
  margin-top: 15px;
}

.mt-\[17px\] {
  margin-top: 17px;
}

.mt-\[1rem\] {
  margin-top: 1rem;
}

.mt-\[23px\] {
  margin-top: 23px;
}

.mt-\[25px\] {
  margin-top: 25px;
}

.mt-\[27px\] {
  margin-top: 27px;
}

.mt-\[30px\] {
  margin-top: 30px;
}

.mt-\[35px\] {
  margin-top: 35px;
}

.mt-\[40px\] {
  margin-top: 40px;
}

.mt-\[50px\] {
  margin-top: 50px;
}

.mt-\[55px\] {
  margin-top: 55px;
}

.mt-\[5px\] {
  margin-top: 5px;
}

.box-border {
  box-sizing: border-box;
}

.line-clamp-1 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 1;
}

.block {
  display: block;
}

.inline-block {
  display: inline-block;
}

.inline {
  display: inline;
}

.flex {
  display: flex;
}

.grid {
  display: grid;
}

.hidden {
  display: none;
}

.aspect-\[1\.5\] {
  aspect-ratio: 1.5;
}

.aspect-square {
  aspect-ratio: 1 / 1;
}

.h-10 {
  height: 2.5rem;
}

.h-6 {
  height: 1.5rem;
}

.h-8 {
  height: 2rem;
}

.h-\[119px\] {
  height: 119px;
}

.h-\[19px\] {
  height: 19px;
}

.h-\[21px\] {
  height: 21px;
}

.h-\[24px\] {
  height: 24px;
}

.h-\[25px\] {
  height: 25px;
}

.h-\[29px\] {
  height: 29px;
}

.h-\[30px\] {
  height: 30px;
}

.h-\[315px\] {
  height: 315px;
}

.h-\[42px\] {
  height: 42px;
}

.h-\[5\.5px\] {
  height: 5.5px;
}

.h-\[50\%\] {
  height: 50%;
}

.h-\[55px\] {
  height: 55px;
}

.h-\[60\%\] {
  height: 60%;
}

.h-\[651\.18px\] {
  height: 651.18px;
}

.h-\[67px\] {
  height: 67px;
}

.h-\[76px\] {
  height: 76px;
}

.h-\[80\%\] {
  height: 80%;
}

.h-auto {
  height: auto;
}

.h-full {
  height: 100%;
}

.max-h-\[220px\] {
  max-height: 220px;
}

.max-h-\[270px\] {
  max-height: 270px;
}

.max-h-\[300px\] {
  max-height: 300px;
}

.max-h-\[35px\] {
  max-height: 35px;
}

.max-h-\[40px\] {
  max-height: 40px;
}

.max-h-\[58px\] {
  max-height: 58px;
}

.max-h-full {
  max-height: 100%;
}

.min-h-\[300px\] {
  min-height: 300px;
}

.w-10 {
  width: 2.5rem;
}

.w-6 {
  width: 1.5rem;
}

.w-8 {
  width: 2rem;
}

.w-\[100\%\] {
  width: 100%;
}

.w-\[120px\] {
  width: 120px;
}

.w-\[180px\] {
  width: 180px;
}

.w-\[18px\] {
  width: 18px;
}

.w-\[190px\] {
  width: 190px;
}

.w-\[19px\] {
  width: 19px;
}

.w-\[1px\] {
  width: 1px;
}

.w-\[206\%\] {
  width: 206%;
}

.w-\[20px\] {
  width: 20px;
}

.w-\[21px\] {
  width: 21px;
}

.w-\[24px\] {
  width: 24px;
}

.w-\[254px\] {
  width: 254px;
}

.w-\[25px\] {
  width: 25px;
}

.w-\[260px\] {
  width: 260px;
}

.w-\[264px\] {
  width: 264px;
}

.w-\[30px\] {
  width: 30px;
}

.w-\[320px\] {
  width: 320px;
}

.w-\[42px\] {
  width: 42px;
}

.w-\[5\.5px\] {
  width: 5.5px;
}

.w-\[50\%\] {
  width: 50%;
}

.w-\[570px\] {
  width: 570px;
}

.w-\[60\%\] {
  width: 60%;
}

.w-\[676px\] {
  width: 676px;
}

.w-\[80\%\] {
  width: 80%;
}

.w-\[calc\(100\%\+30px\)\] {
  width: calc(100% + 30px);
}

.w-\[calc\(50\%-5px\)\] {
  width: calc(50% - 5px);
}

.w-fit {
  width: -moz-fit-content;
  width: fit-content;
}

.w-full {
  width: 100%;
}

.w-screen {
  width: 100vw;
}

.min-w-\[150px\] {
  min-width: 150px;
}

.min-w-\[160px\] {
  min-width: 160px;
}

.max-w-\[1920px\] {
  max-width: 1920px;
}

.max-w-\[202px\] {
  max-width: 202px;
}

.max-w-\[28px\] {
  max-width: 28px;
}

.max-w-\[320px\] {
  max-width: 320px;
}

.max-w-\[343px\] {
  max-width: 343px;
}

.max-w-\[35px\] {
  max-width: 35px;
}

.max-w-\[367px\] {
  max-width: 367px;
}

.max-w-\[372px\] {
  max-width: 372px;
}

.max-w-\[400px\] {
  max-width: 400px;
}

.max-w-\[40px\] {
  max-width: 40px;
}

.max-w-\[459px\] {
  max-width: 459px;
}

.max-w-\[471px\] {
  max-width: 471px;
}

.max-w-\[483px\] {
  max-width: 483px;
}

.max-w-\[531px\] {
  max-width: 531px;
}

.max-w-\[560px\] {
  max-width: 560px;
}

.max-w-\[571px\] {
  max-width: 571px;
}

.max-w-\[60\%\] {
  max-width: 60%;
}

.max-w-\[61\%\] {
  max-width: 61%;
}

.max-w-full {
  max-width: 100%;
}

.flex-1 {
  flex: 1 1 0%;
}

.flex-shrink {
  flex-shrink: 1;
}

.flex-shrink-0 {
  flex-shrink: 0;
}

.shrink-0 {
  flex-shrink: 0;
}

.grow {
  flex-grow: 1;
}

.-translate-x-1\/2 {
  --tw-translate-x: -50%;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.-translate-y-1\/2 {
  --tw-translate-y: -50%;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.translate-x-\[-50\%\] {
  --tw-translate-x: -50%;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.translate-y-\[-50\%\] {
  --tw-translate-y: -50%;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.rotate-0 {
  --tw-rotate: 0deg;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.rotate-180 {
  --tw-rotate: 180deg;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.rotate-90 {
  --tw-rotate: 90deg;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.rotate-\[-90deg\] {
  --tw-rotate: -90deg;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.rotate-\[66\.84deg\] {
  --tw-rotate: 66.84deg;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.scale-\[1\.5\] {
  --tw-scale-x: 1.5;
  --tw-scale-y: 1.5;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.transform {
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.cursor-pointer {
  cursor: pointer;
}

.select-none {
  -webkit-user-select: none;
     -moz-user-select: none;
          user-select: none;
}

.resize {
  resize: both;
}

.grid-cols-1 {
  grid-template-columns: repeat(1, minmax(0, 1fr));
}

.grid-cols-2 {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.grid-cols-4 {
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.flex-col {
  flex-direction: column;
}

.flex-wrap {
  flex-wrap: wrap;
}

.content-end {
  align-content: flex-end;
}

.items-start {
  align-items: flex-start;
}

.items-end {
  align-items: flex-end;
}

.items-center {
  align-items: center;
}

.justify-start {
  justify-content: flex-start;
}

.justify-end {
  justify-content: flex-end;
}

.justify-center {
  justify-content: center;
}

.justify-between {
  justify-content: space-between;
}

.gap-1 {
  grid-gap: 0.25rem;
  gap: 0.25rem;
}

.gap-10 {
  grid-gap: 2.5rem;
  gap: 2.5rem;
}

.gap-2 {
  grid-gap: 0.5rem;
  gap: 0.5rem;
}

.gap-3 {
  grid-gap: 0.75rem;
  gap: 0.75rem;
}

.gap-\[10px\] {
  grid-gap: 10px;
  gap: 10px;
}

.gap-\[13px\] {
  grid-gap: 13px;
  gap: 13px;
}

.gap-\[15px\] {
  grid-gap: 15px;
  gap: 15px;
}

.gap-\[18px\] {
  grid-gap: 18px;
  gap: 18px;
}

.gap-\[20px\] {
  grid-gap: 20px;
  gap: 20px;
}

.gap-\[25px\] {
  grid-gap: 25px;
  gap: 25px;
}

.gap-\[2px\] {
  grid-gap: 2px;
  gap: 2px;
}

.gap-\[30px\] {
  grid-gap: 30px;
  gap: 30px;
}

.gap-\[33px\] {
  grid-gap: 33px;
  gap: 33px;
}

.gap-\[35px\] {
  grid-gap: 35px;
  gap: 35px;
}

.gap-\[37px\] {
  grid-gap: 37px;
  gap: 37px;
}

.gap-\[46px\] {
  grid-gap: 46px;
  gap: 46px;
}

.gap-\[4px\] {
  grid-gap: 4px;
  gap: 4px;
}

.gap-\[5px\] {
  grid-gap: 5px;
  gap: 5px;
}

.gap-\[6px\] {
  grid-gap: 6px;
  gap: 6px;
}

.gap-\[74px\] {
  grid-gap: 74px;
  gap: 74px;
}

.gap-\[8px\] {
  grid-gap: 8px;
  gap: 8px;
}

.gap-\[9px\] {
  grid-gap: 9px;
  gap: 9px;
}

.gap-x-\[10px\] {
  grid-column-gap: 10px;
  -moz-column-gap: 10px;
       column-gap: 10px;
}

.gap-y-10 {
  grid-row-gap: 2.5rem;
  row-gap: 2.5rem;
}

.space-y-2 > :not([hidden]) ~ :not([hidden]) {
  --tw-space-y-reverse: 0;
  margin-top: calc(0.5rem * calc(1 - var(--tw-space-y-reverse)));
  margin-bottom: calc(0.5rem * var(--tw-space-y-reverse));
}

.self-end {
  align-self: flex-end;
}

.overflow-auto {
  overflow: auto;
}

.overflow-hidden {
  overflow: hidden;
}

.overflow-y-auto {
  overflow-y: auto;
}

.whitespace-nowrap {
  white-space: nowrap;
}

.rounded-\[10px\] {
  border-radius: 10px;
}

.rounded-\[12px\] {
  border-radius: 12px;
}

.rounded-\[15px\] {
  border-radius: 15px;
}

.rounded-\[23px\] {
  border-radius: 23px;
}

.rounded-\[30px\] {
  border-radius: 30px;
}

.rounded-\[40px\] {
  border-radius: 40px;
}

.rounded-\[5px\] {
  border-radius: 5px;
}

.rounded-full {
  border-radius: 9999px;
}

.rounded-lg {
  border-radius: 0.5rem;
}

.border {
  border-width: 1px;
}

.border-2 {
  border-width: 2px;
}

.border-\[2px\] {
  border-width: 2px;
}

.border-b {
  border-bottom-width: 1px;
}

.border-t {
  border-top-width: 1px;
}

.border-solid {
  border-style: solid;
}

.border-dashed {
  border-style: dashed;
}

.border-none {
  border-style: none;
}

.border-\[\#0A49BC\] {
  --tw-border-opacity: 1;
  border-color: rgb(10 73 188 / var(--tw-border-opacity, 1));
}

.border-\[\#1E2028\] {
  --tw-border-opacity: 1;
  border-color: rgb(30 32 40 / var(--tw-border-opacity, 1));
}

.border-\[\#E5E5E5\] {
  --tw-border-opacity: 1;
  border-color: rgb(229 229 229 / var(--tw-border-opacity, 1));
}

.border-blue {
  --tw-border-opacity: 1;
  border-color: rgb(10 73 188 / var(--tw-border-opacity, 1));
}

.border-white {
  --tw-border-opacity: 1;
  border-color: rgb(255 255 255 / var(--tw-border-opacity, 1));
}

.border-t-white {
  --tw-border-opacity: 1;
  border-top-color: rgb(255 255 255 / var(--tw-border-opacity, 1));
}

.bg-\[\#0A4ABFAD\] {
  background-color: #0A4ABFAD;
}

.bg-\[\#1B1B1B\] {
  --tw-bg-opacity: 1;
  background-color: rgb(27 27 27 / var(--tw-bg-opacity, 1));
}

.bg-\[\#1C1C1C\] {
  --tw-bg-opacity: 1;
  background-color: rgb(28 28 28 / var(--tw-bg-opacity, 1));
}

.bg-\[\#D3D3D3\] {
  --tw-bg-opacity: 1;
  background-color: rgb(211 211 211 / var(--tw-bg-opacity, 1));
}

.bg-\[\#F1F1F1\] {
  --tw-bg-opacity: 1;
  background-color: rgb(241 241 241 / var(--tw-bg-opacity, 1));
}

.bg-\[\#F5F5F5\] {
  --tw-bg-opacity: 1;
  background-color: rgb(245 245 245 / var(--tw-bg-opacity, 1));
}

.bg-\[\#F9F9F9\] {
  --tw-bg-opacity: 1;
  background-color: rgb(249 249 249 / var(--tw-bg-opacity, 1));
}

.bg-black {
  --tw-bg-opacity: 1;
  background-color: rgb(28 28 28 / var(--tw-bg-opacity, 1));
}

.bg-blue {
  --tw-bg-opacity: 1;
  background-color: rgb(10 73 188 / var(--tw-bg-opacity, 1));
}

.bg-gray_light\/10 {
  background-color: rgb(164 164 164 / 0.1);
}

.bg-transparent {
  background-color: transparent;
}

.bg-white {
  --tw-bg-opacity: 1;
  background-color: rgb(255 255 255 / var(--tw-bg-opacity, 1));
}

.bg-\[linear-gradient\(350\.05deg\2c _\#FDFDFD_47\.5\%\2c _\#E4E4E4_92\.54\%\)\] {
  background-image: linear-gradient(350.05deg, #FDFDFD 47.5%, #E4E4E4 92.54%);
}

.bg-\[url\(\'\/images\/map-background\.png\'\)\] {
  background-image: url('/images/map-background.png');
}

.bg-\[url\(\/images\/catalog\/card-bg\.png\)\] {
  background-image: url(/images/catalog/card-bg.png);
}

.bg-contain {
  background-size: contain;
}

.bg-cover {
  background-size: cover;
}

.bg-\[40\%_0\] {
  background-position: 40% 0;
}

.bg-right {
  background-position: right;
}

.bg-no-repeat {
  background-repeat: no-repeat;
}

.fill-\[\#0A49BC\] {
  fill: #0A49BC;
}

.fill-\[\#777\] {
  fill: #777;
}

.object-contain {
  -o-object-fit: contain;
     object-fit: contain;
}

.object-cover {
  -o-object-fit: cover;
     object-fit: cover;
}

.object-\[0\2c 40\%\] {
  -o-object-position: 0 40%;
     object-position: 0 40%;
}

.object-\[63\%\2c 0\] {
  -o-object-position: 63% 0;
     object-position: 63% 0;
}

.object-center {
  -o-object-position: center;
     object-position: center;
}

.p-0 {
  padding: 0px;
}

.p-3 {
  padding: 0.75rem;
}

.p-\[10px\] {
  padding: 10px;
}

.p-\[10px_18px\] {
  padding: 10px 18px;
}

.p-\[10px_32px\] {
  padding: 10px 32px;
}

.p-\[15px_20px\] {
  padding: 15px 20px;
}

.p-\[19px\] {
  padding: 19px;
}

.p-\[20px_30px\] {
  padding: 20px 30px;
}

.p-\[36px\] {
  padding: 36px;
}

.p-\[36px_16px\] {
  padding: 36px 16px;
}

.p-\[38px_20px_0\] {
  padding: 38px 20px 0;
}

.p-\[5px\] {
  padding: 5px;
}

.px-4 {
  padding-left: 1rem;
  padding-right: 1rem;
}

.px-5 {
  padding-left: 1.25rem;
  padding-right: 1.25rem;
}

.px-\[13px\] {
  padding-left: 13px;
  padding-right: 13px;
}

.px-\[15px\] {
  padding-left: 15px;
  padding-right: 15px;
}

.py-2 {
  padding-top: 0.5rem;
  padding-bottom: 0.5rem;
}

.py-3 {
  padding-top: 0.75rem;
  padding-bottom: 0.75rem;
}

.py-4 {
  padding-top: 1rem;
  padding-bottom: 1rem;
}

.py-\[10px\] {
  padding-top: 10px;
  padding-bottom: 10px;
}

.py-\[30px\] {
  padding-top: 30px;
  padding-bottom: 30px;
}

.py-\[4px\] {
  padding-top: 4px;
  padding-bottom: 4px;
}

.py-\[6px\] {
  padding-top: 6px;
  padding-bottom: 6px;
}

.pb-2 {
  padding-bottom: 0.5rem;
}

.pb-\[30px\] {
  padding-bottom: 30px;
}

.pb-\[50px\] {
  padding-bottom: 50px;
}

.pl-4 {
  padding-left: 1rem;
}

.pl-\[15px\] {
  padding-left: 15px;
}

.pr-10 {
  padding-right: 2.5rem;
}

.pr-3 {
  padding-right: 0.75rem;
}

.pr-\[20px\] {
  padding-right: 20px;
}

.pr-\[2px\] {
  padding-right: 2px;
}

.pt-5 {
  padding-top: 1.25rem;
}

.text-left {
  text-align: left;
}

.text-center {
  text-align: center;
}

.text-right {
  text-align: right;
}

.text-start {
  text-align: start;
}

.align-middle {
  vertical-align: middle;
}

.text-\[10px\] {
  font-size: 10px;
}

.text-\[12px\] {
  font-size: 12px;
}

.text-\[13px\] {
  font-size: 13px;
}

.text-\[14px\] {
  font-size: 14px;
}

.text-\[16px\] {
  font-size: 16px;
}

.text-\[18px\] {
  font-size: 18px;
}

.text-\[20px\] {
  font-size: 20px;
}

.text-\[25px\] {
  font-size: 25px;
}

.text-\[48px\] {
  font-size: 48px;
}

.text-\[50px\] {
  font-size: 50px;
}

.text-\[8px\] {
  font-size: 8px;
}

.text-base {
  font-size: 1rem;
  line-height: 1.5rem;
}

.text-sm {
  font-size: 0.875rem;
  line-height: 1.25rem;
}

.text-xs {
  font-size: 0.75rem;
  line-height: 1rem;
}

.font-bold {
  font-weight: 700;
}

.font-medium {
  font-weight: 500;
}

.font-normal {
  font-weight: 400;
}

.uppercase {
  text-transform: uppercase;
}

.leading-\[1\.1\] {
  line-height: 1.1;
}

.leading-\[1\.25em\] {
  line-height: 1.25em;
}

.leading-\[1\.2\] {
  line-height: 1.2;
}

.leading-\[1\.2em\] {
  line-height: 1.2em;
}

.leading-\[1\.4\] {
  line-height: 1.4;
}

.leading-\[1\.5\] {
  line-height: 1.5;
}

.leading-\[1\.5em\] {
  line-height: 1.5em;
}

.leading-\[17px\] {
  line-height: 17px;
}

.leading-\[19px\] {
  line-height: 19px;
}

.leading-\[20px\] {
  line-height: 20px;
}

.leading-\[47px\] {
  line-height: 47px;
}

.leading-tight {
  line-height: 1.25;
}

.\!text-gray {
  --tw-text-opacity: 1 !important;
  color: rgb(119 119 119 / var(--tw-text-opacity, 1)) !important;
}

.\!text-white {
  --tw-text-opacity: 1 !important;
  color: rgb(255 255 255 / var(--tw-text-opacity, 1)) !important;
}

.\!text-white\/50 {
  color: rgb(255 255 255 / 0.5) !important;
}

.text-\[\#0A49BC\] {
  --tw-text-opacity: 1;
  color: rgb(10 73 188 / var(--tw-text-opacity, 1));
}

.text-\[\#1E2028\] {
  --tw-text-opacity: 1;
  color: rgb(30 32 40 / var(--tw-text-opacity, 1));
}

.text-\[\#1E2028\]\/80 {
  color: rgb(30 32 40 / 0.8);
}

.text-\[\#606060\] {
  --tw-text-opacity: 1;
  color: rgb(96 96 96 / var(--tw-text-opacity, 1));
}

.text-\[\#777777\] {
  --tw-text-opacity: 1;
  color: rgb(119 119 119 / var(--tw-text-opacity, 1));
}

.text-\[\#777\] {
  --tw-text-opacity: 1;
  color: rgb(119 119 119 / var(--tw-text-opacity, 1));
}

.text-\[\#8F8F8F\] {
  --tw-text-opacity: 1;
  color: rgb(143 143 143 / var(--tw-text-opacity, 1));
}

.text-\[\#FFFFFF\] {
  --tw-text-opacity: 1;
  color: rgb(255 255 255 / var(--tw-text-opacity, 1));
}

.text-black {
  --tw-text-opacity: 1;
  color: rgb(28 28 28 / var(--tw-text-opacity, 1));
}

.text-blue {
  --tw-text-opacity: 1;
  color: rgb(10 73 188 / var(--tw-text-opacity, 1));
}

.text-gray {
  --tw-text-opacity: 1;
  color: rgb(119 119 119 / var(--tw-text-opacity, 1));
}

.text-gray_dark {
  --tw-text-opacity: 1;
  color: rgb(96 96 96 / var(--tw-text-opacity, 1));
}

.text-light {
  --tw-text-opacity: 1;
  color: rgb(242 242 242 / var(--tw-text-opacity, 1));
}

.text-white {
  --tw-text-opacity: 1;
  color: rgb(255 255 255 / var(--tw-text-opacity, 1));
}

.text-white\/80 {
  color: rgb(255 255 255 / 0.8);
}

.line-through {
  text-decoration-line: line-through;
}

.no-underline {
  text-decoration-line: none;
}

.opacity-0 {
  opacity: 0;
}

.opacity-35 {
  opacity: 0.35;
}

.opacity-50 {
  opacity: 0.5;
}

.shadow-\[0_2px_8px_0_rgba\(0\2c 0\2c 0\2c 0\.08\)\] {
  --tw-shadow: 0 2px 8px 0 rgba(0,0,0,0.08);
  --tw-shadow-colored: 0 2px 8px 0 var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.shadow-\[0_4px_24px_0_rgba\(0\2c 0\2c 0\2c 0\.07\)\] {
  --tw-shadow: 0 4px 24px 0 rgba(0,0,0,0.07);
  --tw-shadow-colored: 0 4px 24px 0 var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.shadow-\[0px_4px_20px_0px_rgba\(0\2c 0\2c 0\2c 0\.1\)\] {
  --tw-shadow: 0px 4px 20px 0px rgba(0,0,0,0.1);
  --tw-shadow-colored: 0px 4px 20px 0px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.shadow-\[0px_4px_9\.1px_0px_rgba\(0\2c 0\2c 0\2c 0\.13\)\] {
  --tw-shadow: 0px 4px 9.1px 0px rgba(0,0,0,0.13);
  --tw-shadow-colored: 0px 4px 9.1px 0px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.shadow-lg {
  --tw-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  --tw-shadow-colored: 0 10px 15px -3px var(--tw-shadow-color), 0 4px 6px -4px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.outline-none {
  outline: 2px solid transparent;
  outline-offset: 2px;
}

.blur {
  --tw-blur: blur(8px);
  filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow);
}

.filter {
  filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow);
}

.backdrop-filter {
  -webkit-backdrop-filter: var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);
  backdrop-filter: var(--tw-backdrop-blur) var(--tw-backdrop-brightness) var(--tw-backdrop-contrast) var(--tw-backdrop-grayscale) var(--tw-backdrop-hue-rotate) var(--tw-backdrop-invert) var(--tw-backdrop-opacity) var(--tw-backdrop-saturate) var(--tw-backdrop-sepia);
}

.transition-\[background-color\2c opacity\] {
  transition-property: background-color,opacity;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-\[transform\2c background-color\] {
  transition-property: transform,background-color;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-\[transform\2c opacity\] {
  transition-property: transform,opacity;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-colors {
  transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-opacity {
  transition-property: opacity;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.transition-transform {
  transition-property: transform;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

.duration-100 {
  transition-duration: 100ms;
}

.duration-200 {
  transition-duration: 200ms;
}

.duration-300 {
  transition-duration: 300ms;
}

.\~text-\[12px\]\/\[18px\] {
  font-size: clamp(12px,10.8px + 0.38vw,18px)/* fluid type from 12px at 320px to 18px at 1920px */;
}

.\~text-\[14px\]\/\[18px\] {
  font-size: clamp(14px,13.2px + 0.25vw,18px)/* fluid type from 14px at 320px to 18px at 1920px */;
}

.\~text-\[14px\]\/\[20px\] {
  font-size: clamp(14px,12.8px + 0.38vw,20px)/* fluid type from 14px at 320px to 20px at 1920px */;
}

.\~text-\[14px\]\/\[22px\] {
  font-size: clamp(14px,12.4px + 0.5vw,22px)/* fluid type from 14px at 320px to 22px at 1920px */;
}

.\~text-\[25px\]\/\[35px\] {
  font-size: clamp(25px,23px + 0.63vw,35px)/* fluid type from 25px at 320px to 35px at 1920px */;
}

.\~text-\[45px\]\/\[75px\] {
  font-size: clamp(45px,39px + 1.88vw,75px)/* fluid type from 45px at 320px to 75px at 1920px */;
}

.\~mt-\[15px\]\/\[35px\] {
  margin-top: clamp(15px,11px + 1.25vw,35px)/* fluid from 15px at 320px to 35px at 1920px */;
}

.\~mt-\[20px\]\/\[120px\] {
  margin-top: clamp(20px,0px + 6.25vw,120px)/* fluid from 20px at 320px to 120px at 1920px */;
}

.\~mt-\[30px\]\/\[50px\] {
  margin-top: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
}

.\~mt-\[60px\]\/\[120px\] {
  margin-top: clamp(60px,48px + 3.75vw,120px)/* fluid from 60px at 320px to 120px at 1920px */;
}

.\~mt-\[60px\]\/\[96px\] {
  margin-top: clamp(60px,52.8px + 2.25vw,96px)/* fluid from 60px at 320px to 96px at 1920px */;
}

.\~mb-\[30px\]\/\[36px\] {
  margin-bottom: clamp(30px,28.8px + 0.38vw,36px)/* fluid from 30px at 320px to 36px at 1920px */;
}

.\~mb-\[30px\]\/\[50px\] {
  margin-bottom: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
}

.\~h-\[22px\]\/\[36px\] {
  height: clamp(22px,19.2px + 0.88vw,36px)/* fluid from 22px at 320px to 36px at 1920px */;
}

.\~h-\[42px\]\/\[76px\] {
  height: clamp(42px,35.2px + 2.13vw,76px)/* fluid from 42px at 320px to 76px at 1920px */;
}

.\~w-\[198px\]\/\[278px\] {
  width: clamp(198px,182px + 5vw,278px)/* fluid from 198px at 320px to 278px at 1920px */;
}

.\~w-\[22px\]\/\[36px\] {
  width: clamp(22px,19.2px + 0.88vw,36px)/* fluid from 22px at 320px to 36px at 1920px */;
}

.\~w-\[42px\]\/\[76px\] {
  width: clamp(42px,35.2px + 2.13vw,76px)/* fluid from 42px at 320px to 76px at 1920px */;
}

.\~w-\[85px\]\/\[170px\] {
  width: clamp(85px,68px + 5.31vw,170px)/* fluid from 85px at 320px to 170px at 1920px */;
}

.\~gap-\[10px\]\/\[30px\] {
  grid-gap: clamp(10px,6px + 1.25vw,30px)/* fluid from 10px at 320px to 30px at 1920px */;
  gap: clamp(10px,6px + 1.25vw,30px)/* fluid from 10px at 320px to 30px at 1920px */;
}

.\~gap-\[30px\]\/\[50px\] {
  grid-gap: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
  gap: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
}

.\~rounded-\[15px\]\/\[30px\] {
  border-radius: clamp(15px,12px + 0.94vw,30px)/* fluid from 15px at 320px to 30px at 1920px */;
}

.\~px-\[15px\]\/\[50px\] {
  padding-left: clamp(15px,8px + 2.19vw,50px)/* fluid from 15px at 320px to 50px at 1920px */;
  padding-right: clamp(15px,8px + 2.19vw,50px)/* fluid from 15px at 320px to 50px at 1920px */;
}

.\~py-\[15px\]\/\[50px\] {
  padding-top: clamp(15px,8px + 2.19vw,50px)/* fluid from 15px at 320px to 50px at 1920px */;
  padding-bottom: clamp(15px,8px + 2.19vw,50px)/* fluid from 15px at 320px to 50px at 1920px */;
}

.\~py-\[30px\]\/\[50px\] {
  padding-top: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
  padding-bottom: clamp(30px,26px + 1.25vw,50px)/* fluid from 30px at 320px to 50px at 1920px */;
}

.\~pt-\[40px\]\/\[100px\] {
  padding-top: clamp(40px,28px + 3.75vw,100px)/* fluid from 40px at 320px to 100px at 1920px */;
}

.placeholder\:text-gray_dark::-moz-placeholder {
  --tw-text-opacity: 1;
  color: rgb(96 96 96 / var(--tw-text-opacity, 1));
}

.placeholder\:text-gray_dark::placeholder {
  --tw-text-opacity: 1;
  color: rgb(96 96 96 / var(--tw-text-opacity, 1));
}

.placeholder\:text-white\/50::-moz-placeholder {
  color: rgb(255 255 255 / 0.5);
}

.placeholder\:text-white\/50::placeholder {
  color: rgb(255 255 255 / 0.5);
}

.hover\:-translate-y-\[5px\]:hover {
  --tw-translate-y: -5px;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.hover\:translate-y-\[-2px\]:hover {
  --tw-translate-y: -2px;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.hover\:border-\[\#25D366\]:hover {
  --tw-border-opacity: 1;
  border-color: rgb(37 211 102 / var(--tw-border-opacity, 1));
}

.hover\:bg-\[\#25D366\]:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(37 211 102 / var(--tw-bg-opacity, 1));
}

.hover\:bg-\[\#2a2a2a\]:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(42 42 42 / var(--tw-bg-opacity, 1));
}

.hover\:bg-\[\#333333\]:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(51 51 51 / var(--tw-bg-opacity, 1));
}

.hover\:bg-\[\#f8f8f8\]:hover {
  --tw-bg-opacity: 1;
  background-color: rgb(248 248 248 / var(--tw-bg-opacity, 1));
}

.hover\:text-\[\#0A49BC\]:hover {
  --tw-text-opacity: 1;
  color: rgb(10 73 188 / var(--tw-text-opacity, 1));
}

.hover\:opacity-70:hover {
  opacity: 0.7;
}

.hover\:opacity-80:hover {
  opacity: 0.8;
}

.hover\:shadow-\[0px_8px_30px_0px_rgba\(0\2c 0\2c 0\2c 0\.15\)\]:hover {
  --tw-shadow: 0px 8px 30px 0px rgba(0,0,0,0.15);
  --tw-shadow-colored: 0px 8px 30px 0px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.hover\:shadow-md:hover {
  --tw-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
  --tw-shadow-colored: 0 4px 6px -1px var(--tw-shadow-color), 0 2px 4px -2px var(--tw-shadow-color);
  box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
}

.disabled\:pointer-events-none:disabled {
  pointer-events: none;
}

.disabled\:opacity-70:disabled {
  opacity: 0.7;
}

.group:hover .group-hover\:scale-105 {
  --tw-scale-x: 1.05;
  --tw-scale-y: 1.05;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.group:hover .group-hover\:scale-110 {
  --tw-scale-x: 1.1;
  --tw-scale-y: 1.1;
  transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
}

.group:hover .group-hover\:text-\[\#0A49BC\] {
  --tw-text-opacity: 1;
  color: rgb(10 73 188 / var(--tw-text-opacity, 1));
}

.group:hover .group-hover\:text-blue {
  --tw-text-opacity: 1;
  color: rgb(10 73 188 / var(--tw-text-opacity, 1));
}

.group:active .group-active\:opacity-70 {
  opacity: 0.7;
}

.\~md\/lg\:\~gap-\[25px\]\/\[80px\] {
  grid-gap: clamp(25px,-45.64px + 9.2vw,80px)/* fluid from 25px at 768px to 80px at 1366px */;
  gap: clamp(25px,-45.64px + 9.2vw,80px)/* fluid from 25px at 768px to 80px at 1366px */;
}

.\~md\:p-\[20px\] {

  /*
error - Fluid variants can only be used with fluid utilities
*/
}

.\~md\:p-\[50px_0_50px_50px\] {

  /*
error - Fluid variants can only be used with fluid utilities
*/
}

.\~md\:text-\[25px\] {

  /*
error - Fluid variants can only be used with fluid utilities
*/
}

.\~md\:\~pt-\[27px\]\/\[35px\] {
  padding-top: clamp(27px,21.67px + 0.69vw,35px)/* fluid from 27px at 768px to 35px at 1920px */;
}

.\~\/md\:\!\~text-\[14px\]\/\[20px\] {
  font-size: clamp(14px,9.71px + 1.34vw,20px)/* fluid type from 14px at 320px to 20px at 768px */ !important;
}

.\~\/md\:\~text-\[10px\]\/\[14px\] {
  font-size: clamp(10px,7.14px + 0.89vw,14px)/* fluid type from 10px at 320px to 14px at 768px */;
}

.\~\/md\:\~text-\[10px\]\/\[16px\] {
  font-size: clamp(10px,5.71px + 1.34vw,16px)/* fluid type from 10px at 320px to 16px at 768px */;
}

.\~\/md\:\~text-\[10px\]\/\[18px\] {
  font-size: clamp(10px,4.29px + 1.79vw,18px)/* fluid type from 10px at 320px to 18px at 768px */;
}

.\~\/md\:\~text-\[12px\]\/\[14px\] {
  font-size: clamp(12px,10.57px + 0.45vw,14px)/* fluid type from 12px at 320px to 14px at 768px */;
}

.\~\/md\:\~text-\[12px\]\/\[16px\] {
  font-size: clamp(12px,9.14px + 0.89vw,16px)/* fluid type from 12px at 320px to 16px at 768px */;
}

.\~\/md\:\~text-\[12px\]\/\[18px\] {
  font-size: clamp(12px,7.71px + 1.34vw,18px)/* fluid type from 12px at 320px to 18px at 768px */;
}

.\~\/md\:\~text-\[12px\]\/\[20px\] {
  font-size: clamp(12px,6.29px + 1.79vw,20px)/* fluid type from 12px at 320px to 20px at 768px */;
}

.\~\/md\:\~text-\[12px\]\/\[22px\] {
  font-size: clamp(12px,4.86px + 2.23vw,22px)/* fluid type from 12px at 320px to 22px at 768px */;
}

.\~\/md\:\~text-\[14px\]\/\[16px\] {
  font-size: clamp(14px,12.57px + 0.45vw,16px)/* fluid type from 14px at 320px to 16px at 768px */;
}

.\~\/md\:\~text-\[14px\]\/\[18px\] {
  font-size: clamp(14px,11.14px + 0.89vw,18px)/* fluid type from 14px at 320px to 18px at 768px */;
}

.\~\/md\:\~text-\[14px\]\/\[21px\] {
  font-size: clamp(14px,9px + 1.56vw,21px)/* fluid type from 14px at 320px to 21px at 768px */;
}

.\~\/md\:\~text-\[14px\]\/\[22px\] {
  font-size: clamp(14px,8.29px + 1.79vw,22px)/* fluid type from 14px at 320px to 22px at 768px */;
}

.\~\/md\:\~text-\[15px\]\/\[16px\] {
  font-size: clamp(15px,14.29px + 0.22vw,16px)/* fluid type from 15px at 320px to 16px at 768px */;
}

.\~\/md\:\~text-\[16px\]\/\[20px\] {
  font-size: clamp(16px,13.14px + 0.89vw,20px)/* fluid type from 16px at 320px to 20px at 768px */;
}

.\~\/md\:\~text-\[16px\]\/\[25px\] {
  font-size: clamp(16px,9.57px + 2.01vw,25px)/* fluid type from 16px at 320px to 25px at 768px */;
}

.\~\/md\:\~text-\[18px\]\/\[25px\] {
  font-size: clamp(18px,13px + 1.56vw,25px)/* fluid type from 18px at 320px to 25px at 768px */;
}

.\~\/md\:\~text-\[20px\]\/\[25px\] {
  font-size: clamp(20px,16.43px + 1.12vw,25px)/* fluid type from 20px at 320px to 25px at 768px */;
}

.\~\/md\:\~text-\[8px\]\/\[14px\] {
  font-size: clamp(8px,3.71px + 1.34vw,14px)/* fluid type from 8px at 320px to 14px at 768px */;
}

.\~\/md\:\~bottom-\[5px\]\/\[15px\] {
  bottom: clamp(5px,-2.14px + 2.23vw,15px)/* fluid from 5px at 320px to 15px at 768px */;
}

.\~\/md\:\~my-\[15px\]\/\[25px\] {
  margin-top: clamp(15px,7.86px + 2.23vw,25px)/* fluid from 15px at 320px to 25px at 768px */;
  margin-bottom: clamp(15px,7.86px + 2.23vw,25px)/* fluid from 15px at 320px to 25px at 768px */;
}

.\~\/md\:\~my-\[30px\]\/\[50px\] {
  margin-top: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
  margin-bottom: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
}

.\~\/md\:\~mt-\[10px\]\/\[15px\] {
  margin-top: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~mt-\[15px\]\/\[20px\] {
  margin-top: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~mt-\[15px\]\/\[35px\] {
  margin-top: clamp(15px,0.71px + 4.46vw,35px)/* fluid from 15px at 320px to 35px at 768px */;
}

.\~\/md\:\~mt-\[17px\]\/\[35px\] {
  margin-top: clamp(17px,4.14px + 4.02vw,35px)/* fluid from 17px at 320px to 35px at 768px */;
}

.\~\/md\:\~mt-\[20px\]\/\[35px\] {
  margin-top: clamp(20px,9.29px + 3.35vw,35px)/* fluid from 20px at 320px to 35px at 768px */;
}

.\~\/md\:\~mt-\[20px\]\/\[40px\] {
  margin-top: clamp(20px,5.71px + 4.46vw,40px)/* fluid from 20px at 320px to 40px at 768px */;
}

.\~\/md\:\~mt-\[30px\]\/\[120px\] {
  margin-top: clamp(30px,-34.29px + 20.09vw,120px)/* fluid from 30px at 320px to 120px at 768px */;
}

.\~\/md\:\~mt-\[30px\]\/\[50px\] {
  margin-top: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
}

.\~\/md\:\~mt-\[55px\]\/\[120px\] {
  margin-top: clamp(55px,8.57px + 14.51vw,120px)/* fluid from 55px at 320px to 120px at 768px */;
}

.\~\/md\:\~mt-\[5px\]\/\[10px\] {
  margin-top: clamp(5px,1.43px + 1.12vw,10px)/* fluid from 5px at 320px to 10px at 768px */;
}

.\~\/md\:\~mt-\[60px\]\/\[110px\] {
  margin-top: clamp(60px,24.29px + 11.16vw,110px)/* fluid from 60px at 320px to 110px at 768px */;
}

.\~\/md\:\~mt-\[60px\]\/\[120px\] {
  margin-top: clamp(60px,17.14px + 13.39vw,120px)/* fluid from 60px at 320px to 120px at 768px */;
}

.\~\/md\:\~mt-\[80px\]\/\[50px\] {
  margin-top: clamp(50px,101.43px + -6.7vw,80px)/* fluid from 80px at 320px to 50px at 768px */;
}

.\~\/md\:\~mr-\[60px\]\/\[0\] {
  margin-right: clamp(0px,102.86px + -13.39vw,60px)/* fluid from 60px at 320px to 0px at 768px */;
}

.\~\/md\:\~mb-\[15px\]\/\[20px\] {
  margin-bottom: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~mb-\[25px\]\/\[35px\] {
  margin-bottom: clamp(25px,17.86px + 2.23vw,35px)/* fluid from 25px at 320px to 35px at 768px */;
}

.\~\/md\:\~mb-\[30px\]\/\[20px\] {
  margin-bottom: clamp(20px,37.14px + -2.23vw,30px)/* fluid from 30px at 320px to 20px at 768px */;
}

.\~\/md\:\~mb-\[30px\]\/\[50px\] {
  margin-bottom: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
}

.\~\/md\:\~h-\[10px\]\/\[15px\] {
  height: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~h-\[15\.33px\]\/\[20px\] {
  height: clamp(15.33px,11.99px + 1.04vw,20px)/* fluid from 15.33px at 320px to 20px at 768px */;
}

.\~\/md\:\~h-\[17px\]\/\[28px\] {
  height: clamp(17px,9.14px + 2.46vw,28px)/* fluid from 17px at 320px to 28px at 768px */;
}

.\~\/md\:\~h-\[20px\]\/\[25px\] {
  height: clamp(20px,16.43px + 1.12vw,25px)/* fluid from 20px at 320px to 25px at 768px */;
}

.\~\/md\:\~h-\[20px\]\/\[28px\] {
  height: clamp(20px,14.29px + 1.79vw,28px)/* fluid from 20px at 320px to 28px at 768px */;
}

.\~\/md\:\~h-\[20px\]\/\[30px\] {
  height: clamp(20px,12.86px + 2.23vw,30px)/* fluid from 20px at 320px to 30px at 768px */;
}

.\~\/md\:\~h-\[20px\]\/\[46px\] {
  height: clamp(20px,1.43px + 5.8vw,46px)/* fluid from 20px at 320px to 46px at 768px */;
}

.\~\/md\:\~h-\[25px\]\/\[30px\] {
  height: clamp(25px,21.43px + 1.12vw,30px)/* fluid from 25px at 320px to 30px at 768px */;
}

.\~\/md\:\~h-\[25px\]\/\[35px\] {
  height: clamp(25px,17.86px + 2.23vw,35px)/* fluid from 25px at 320px to 35px at 768px */;
}

.\~\/md\:\~h-\[28px\]\/\[45px\] {
  height: clamp(28px,15.86px + 3.79vw,45px)/* fluid from 28px at 320px to 45px at 768px */;
}

.\~\/md\:\~h-\[28px\]\/\[50px\] {
  height: clamp(28px,12.29px + 4.91vw,50px)/* fluid from 28px at 320px to 50px at 768px */;
}

.\~\/md\:\~h-\[315px\]\/\[383px\] {
  height: clamp(315px,266.43px + 15.18vw,383px)/* fluid from 315px at 320px to 383px at 768px */;
}

.\~\/md\:\~h-\[35px\]\/\[45px\] {
  height: clamp(35px,27.86px + 2.23vw,45px)/* fluid from 35px at 320px to 45px at 768px */;
}

.\~\/md\:\~h-\[40px\]\/\[50px\] {
  height: clamp(40px,32.86px + 2.23vw,50px)/* fluid from 40px at 320px to 50px at 768px */;
}

.\~\/md\:\~h-\[40px\]\/\[64px\] {
  height: clamp(40px,22.86px + 5.36vw,64px)/* fluid from 40px at 320px to 64px at 768px */;
}

.\~\/md\:\~h-\[42px\]\/\[70px\] {
  height: clamp(42px,22px + 6.25vw,70px)/* fluid from 42px at 320px to 70px at 768px */;
}

.\~\/md\:\~h-\[42px\]\/\[76px\] {
  height: clamp(42px,17.71px + 7.59vw,76px)/* fluid from 42px at 320px to 76px at 768px */;
}

.\~\/md\:\~h-\[449px\]\/\[619px\] {
  height: clamp(449px,327.57px + 37.95vw,619px)/* fluid from 449px at 320px to 619px at 768px */;
}

.\~\/md\:\~h-\[50px\]\/\[65px\] {
  height: clamp(50px,39.29px + 3.35vw,65px)/* fluid from 50px at 320px to 65px at 768px */;
}

.\~\/md\:\~h-\[9px\]\/\[12px\] {
  height: clamp(9px,6.86px + 0.67vw,12px)/* fluid from 9px at 320px to 12px at 768px */;
}

.\~\/md\:\~w-\[10px\]\/\[15px\] {
  width: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~w-\[12px\]\/\[16px\] {
  width: clamp(12px,9.14px + 0.89vw,16px)/* fluid from 12px at 320px to 16px at 768px */;
}

.\~\/md\:\~w-\[15\.33px\]\/\[20px\] {
  width: clamp(15.33px,11.99px + 1.04vw,20px)/* fluid from 15.33px at 320px to 20px at 768px */;
}

.\~\/md\:\~w-\[19px\]\/\[33px\] {
  width: clamp(19px,9px + 3.13vw,33px)/* fluid from 19px at 320px to 33px at 768px */;
}

.\~\/md\:\~w-\[20px\]\/\[25px\] {
  width: clamp(20px,16.43px + 1.12vw,25px)/* fluid from 20px at 320px to 25px at 768px */;
}

.\~\/md\:\~w-\[20px\]\/\[30px\] {
  width: clamp(20px,12.86px + 2.23vw,30px)/* fluid from 20px at 320px to 30px at 768px */;
}

.\~\/md\:\~w-\[20px\]\/\[46px\] {
  width: clamp(20px,1.43px + 5.8vw,46px)/* fluid from 20px at 320px to 46px at 768px */;
}

.\~\/md\:\~w-\[210px\]\/\[254px\] {
  width: clamp(210px,178.57px + 9.82vw,254px)/* fluid from 210px at 320px to 254px at 768px */;
}

.\~\/md\:\~w-\[250px\]\/\[285px\] {
  width: clamp(250px,225px + 7.81vw,285px)/* fluid from 250px at 320px to 285px at 768px */;
}

.\~\/md\:\~w-\[25px\]\/\[33px\] {
  width: clamp(25px,19.29px + 1.79vw,33px)/* fluid from 25px at 320px to 33px at 768px */;
}

.\~\/md\:\~w-\[28px\]\/\[45px\] {
  width: clamp(28px,15.86px + 3.79vw,45px)/* fluid from 28px at 320px to 45px at 768px */;
}

.\~\/md\:\~w-\[28px\]\/\[50px\] {
  width: clamp(28px,12.29px + 4.91vw,50px)/* fluid from 28px at 320px to 50px at 768px */;
}

.\~\/md\:\~w-\[35px\]\/\[45px\] {
  width: clamp(35px,27.86px + 2.23vw,45px)/* fluid from 35px at 320px to 45px at 768px */;
}

.\~\/md\:\~w-\[39px\]\/\[50px\] {
  width: clamp(39px,31.14px + 2.46vw,50px)/* fluid from 39px at 320px to 50px at 768px */;
}

.\~\/md\:\~w-\[42px\]\/\[70px\] {
  width: clamp(42px,22px + 6.25vw,70px)/* fluid from 42px at 320px to 70px at 768px */;
}

.\~\/md\:\~w-\[42px\]\/\[76px\] {
  width: clamp(42px,17.71px + 7.59vw,76px)/* fluid from 42px at 320px to 76px at 768px */;
}

.\~\/md\:\~w-\[45px\]\/\[55px\] {
  width: clamp(45px,37.86px + 2.23vw,55px)/* fluid from 45px at 320px to 55px at 768px */;
}

.\~\/md\:\~w-\[49px\]\/\[60px\] {
  width: clamp(49px,41.14px + 2.46vw,60px)/* fluid from 49px at 320px to 60px at 768px */;
}

.\~\/md\:\~max-w-\[300px\]\/\[468px\] {
  max-width: clamp(300px,180px + 37.5vw,468px)/* fluid from 300px at 320px to 468px at 768px */;
}

.\~\/md\:\~gap-\[10px\]\/\[15px\] {
  grid-gap: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
  gap: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~gap-\[10px\]\/\[20px\] {
  grid-gap: clamp(10px,2.86px + 2.23vw,20px)/* fluid from 10px at 320px to 20px at 768px */;
  gap: clamp(10px,2.86px + 2.23vw,20px)/* fluid from 10px at 320px to 20px at 768px */;
}

.\~\/md\:\~gap-\[10px\]\/\[30px\] {
  grid-gap: clamp(10px,-4.29px + 4.46vw,30px)/* fluid from 10px at 320px to 30px at 768px */;
  gap: clamp(10px,-4.29px + 4.46vw,30px)/* fluid from 10px at 320px to 30px at 768px */;
}

.\~\/md\:\~gap-\[15px\]\/\[20px\] {
  grid-gap: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
  gap: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~gap-\[20px\]\/\[20px\] {

  /*
error - Start and end values are both `20px`
*/
}

.\~\/md\:\~gap-\[2px\]\/\[16px\] {
  grid-gap: clamp(2px,-8px + 3.13vw,16px)/* fluid from 2px at 320px to 16px at 768px */;
  gap: clamp(2px,-8px + 3.13vw,16px)/* fluid from 2px at 320px to 16px at 768px */;
}

.\~\/md\:\~gap-\[2px\]\/\[31px\] {
  grid-gap: clamp(2px,-18.71px + 6.47vw,31px)/* fluid from 2px at 320px to 31px at 768px */;
  gap: clamp(2px,-18.71px + 6.47vw,31px)/* fluid from 2px at 320px to 31px at 768px */;
}

.\~\/md\:\~gap-\[5px\]\/\[10px\] {
  grid-gap: clamp(5px,1.43px + 1.12vw,10px)/* fluid from 5px at 320px to 10px at 768px */;
  gap: clamp(5px,1.43px + 1.12vw,10px)/* fluid from 5px at 320px to 10px at 768px */;
}

.\~\/md\:\~gap-\[5px\]\/\[13px\] {
  grid-gap: clamp(5px,-0.71px + 1.79vw,13px)/* fluid from 5px at 320px to 13px at 768px */;
  gap: clamp(5px,-0.71px + 1.79vw,13px)/* fluid from 5px at 320px to 13px at 768px */;
}

.\~\/md\:\~rounded-\[15px\]\/\[20px\] {
  border-radius: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~rounded-\[15px\]\/\[30px\] {
  border-radius: clamp(15px,4.29px + 3.35vw,30px)/* fluid from 15px at 320px to 30px at 768px */;
}

.\~\/md\:\~rounded-\[20px\]\/\[30px\] {
  border-radius: clamp(20px,12.86px + 2.23vw,30px)/* fluid from 20px at 320px to 30px at 768px */;
}

.\~\/md\:\~rounded-\[4px\]\/\[5px\] {
  border-radius: clamp(4px,3.29px + 0.22vw,5px)/* fluid from 4px at 320px to 5px at 768px */;
}

.\~\/md\:\~rounded-\[5px\]\/\[10px\] {
  border-radius: clamp(5px,1.43px + 1.12vw,10px)/* fluid from 5px at 320px to 10px at 768px */;
}

.\~\/md\:\~rounded-\[5px\]\/\[15px\] {
  border-radius: clamp(5px,-2.14px + 2.23vw,15px)/* fluid from 5px at 320px to 15px at 768px */;
}

.\~\/md\:\~rounded-\[8px\]\/\[10px\] {
  border-radius: clamp(8px,6.57px + 0.45vw,10px)/* fluid from 8px at 320px to 10px at 768px */;
}

.\~\/md\:\~p-\[10px\]\/\[15px\] {
  padding: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~p-\[10px\]\/\[20px\] {
  padding: clamp(10px,2.86px + 2.23vw,20px)/* fluid from 10px at 320px to 20px at 768px */;
}

.\~\/md\:\~p-\[12px\]\/\[17px\] {
  padding: clamp(12px,8.43px + 1.12vw,17px)/* fluid from 12px at 320px to 17px at 768px */;
}

.\~\/md\:\~p-\[5px\]\/\[8px\] {
  padding: clamp(5px,2.86px + 0.67vw,8px)/* fluid from 5px at 320px to 8px at 768px */;
}

.\~\/md\:\~px-\[10px\]\/\[35px\] {
  padding-left: clamp(10px,-7.86px + 5.58vw,35px)/* fluid from 10px at 320px to 35px at 768px */;
  padding-right: clamp(10px,-7.86px + 5.58vw,35px)/* fluid from 10px at 320px to 35px at 768px */;
}

.\~\/md\:\~px-\[12px\]\/\[20px\] {
  padding-left: clamp(12px,6.29px + 1.79vw,20px)/* fluid from 12px at 320px to 20px at 768px */;
  padding-right: clamp(12px,6.29px + 1.79vw,20px)/* fluid from 12px at 320px to 20px at 768px */;
}

.\~\/md\:\~px-\[15px\]\/\[20px\] {
  padding-left: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
  padding-right: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~px-\[15px\]\/\[24px\] {
  padding-left: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
  padding-right: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
}

.\~\/md\:\~px-\[15px\]\/\[36px\] {
  padding-left: clamp(15px,0px + 4.69vw,36px)/* fluid from 15px at 320px to 36px at 768px */;
  padding-right: clamp(15px,0px + 4.69vw,36px)/* fluid from 15px at 320px to 36px at 768px */;
}

.\~\/md\:\~px-\[15px\]\/\[50px\] {
  padding-left: clamp(15px,-10px + 7.81vw,50px)/* fluid from 15px at 320px to 50px at 768px */;
  padding-right: clamp(15px,-10px + 7.81vw,50px)/* fluid from 15px at 320px to 50px at 768px */;
}

.\~\/md\:\~px-\[40px\]\/\[55px\] {
  padding-left: clamp(40px,29.29px + 3.35vw,55px)/* fluid from 40px at 320px to 55px at 768px */;
  padding-right: clamp(40px,29.29px + 3.35vw,55px)/* fluid from 40px at 320px to 55px at 768px */;
}

.\~\/md\:\~py-\[15px\]\/\[20px\] {
  padding-top: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
  padding-bottom: clamp(15px,11.43px + 1.12vw,20px)/* fluid from 15px at 320px to 20px at 768px */;
}

.\~\/md\:\~py-\[15px\]\/\[24px\] {
  padding-top: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
  padding-bottom: clamp(15px,8.57px + 2.01vw,24px)/* fluid from 15px at 320px to 24px at 768px */;
}

.\~\/md\:\~py-\[30px\]\/\[45px\] {
  padding-top: clamp(30px,19.29px + 3.35vw,45px)/* fluid from 30px at 320px to 45px at 768px */;
  padding-bottom: clamp(30px,19.29px + 3.35vw,45px)/* fluid from 30px at 320px to 45px at 768px */;
}

.\~\/md\:\~py-\[30px\]\/\[50px\] {
  padding-top: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
  padding-bottom: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
}

.\~\/md\:\~pt-\[10px\]\/\[15px\] {
  padding-top: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~pt-\[30px\]\/\[50px\] {
  padding-top: clamp(30px,15.71px + 4.46vw,50px)/* fluid from 30px at 320px to 50px at 768px */;
}

.\~\/md\:\~pr-\[10px\]\/\[15px\] {
  padding-right: clamp(10px,6.43px + 1.12vw,15px)/* fluid from 10px at 320px to 15px at 768px */;
}

.\~\/md\:\~pr-\[3px\]\/\[26px\] {
  padding-right: clamp(3px,-13.43px + 5.13vw,26px)/* fluid from 3px at 320px to 26px at 768px */;
}

.\~\/md\:\~pb-\[20px\]\/\[18px\] {
  padding-bottom: clamp(18px,21.43px + -0.45vw,20px)/* fluid from 20px at 320px to 18px at 768px */;
}

.\~\/md\:\~pl-\[15px\]\/\[50px\] {
  padding-left: clamp(15px,-10px + 7.81vw,50px)/* fluid from 15px at 320px to 50px at 768px */;
}

.\~\/md\:\!\~leading-\[17px\]\/\[29px\] {
  line-height: clamp(17px,8.43px + 2.68vw,29px)/* fluid from 17px at 320px to 29px at 768px */ !important;
}

.\~\/md\:\~leading-\[10px\]\/\[17px\] {
  line-height: clamp(10px,5px + 1.56vw,17px)/* fluid from 10px at 320px to 17px at 768px */;
}

.\~\/md\:\~leading-\[12px\]\/\[17px\] {
  line-height: clamp(12px,8.43px + 1.12vw,17px)/* fluid from 12px at 320px to 17px at 768px */;
}

.\~\/md\:\~leading-\[12px\]\/\[22px\] {
  line-height: clamp(12px,4.86px + 2.23vw,22px)/* fluid from 12px at 320px to 22px at 768px */;
}

.\~\/md\:\~leading-\[14px\]\/\[17px\] {
  line-height: clamp(14px,11.86px + 0.67vw,17px)/* fluid from 14px at 320px to 17px at 768px */;
}

.\~\/md\:\~leading-\[15px\]\/\[19px\] {
  line-height: clamp(15px,12.14px + 0.89vw,19px)/* fluid from 15px at 320px to 19px at 768px */;
}

.\~\/md\:\~leading-\[16px\]\/\[20px\] {
  line-height: clamp(16px,13.14px + 0.89vw,20px)/* fluid from 16px at 320px to 20px at 768px */;
}

.\~\/md\:\~leading-\[17px\]\/\[19px\] {
  line-height: clamp(17px,15.57px + 0.45vw,19px)/* fluid from 17px at 320px to 19px at 768px */;
}

.\~\/md\:\~leading-\[20px\]\/\[24\.2px\] {
  line-height: clamp(20px,17px + 0.94vw,24.2px)/* fluid from 20px at 320px to 24.2px at 768px */;
}

.\~\/md\:\~leading-\[20px\]\/\[28px\] {
  line-height: clamp(20px,14.29px + 1.79vw,28px)/* fluid from 20px at 320px to 28px at 768px */;
}

.\~\/md\:\~leading-\[20px\]\/\[30px\] {
  line-height: clamp(20px,12.86px + 2.23vw,30px)/* fluid from 20px at 320px to 30px at 768px */;
}

@media (pointer: fine) {

  .fine\:duration-300 {
    transition-duration: 300ms;
  }

  .group:hover .fine\:group-hover\:text-white {
    --tw-text-opacity: 1;
    color: rgb(255 255 255 / var(--tw-text-opacity, 1));
  }

  .group:hover .fine\:group-hover\:opacity-100 {
    opacity: 1;
  }

  .group:hover .fine\:group-hover\:opacity-70 {
    opacity: 0.7;
  }
}

@media (min-width: 320px) {

  .sm\:grid-cols-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .sm\:\~sm\/md\:\~max-h-\[100px\]\/\[260px\] {
    max-height: clamp(100px,-14.29px + 35.71vw,260px)/* fluid from 100px at 320px to 260px at 768px */;
  }
}

@media (min-width: 768px) {

  .md\:absolute {
    position: absolute;
  }

  .md\:-order-1 {
    order: -1;
  }

  .md\:order-2 {
    order: 2;
  }

  .md\:mx-0 {
    margin-left: 0px;
    margin-right: 0px;
  }

  .md\:mx-\[0\] {
    margin-left: 0;
    margin-right: 0;
  }

  .md\:mb-0 {
    margin-bottom: 0px;
  }

  .md\:mb-10 {
    margin-bottom: 2.5rem;
  }

  .md\:mb-\[20px\] {
    margin-bottom: 20px;
  }

  .md\:mb-\[48px\] {
    margin-bottom: 48px;
  }

  .md\:ml-0 {
    margin-left: 0px;
  }

  .md\:mr-0 {
    margin-right: 0px;
  }

  .md\:mt-0 {
    margin-top: 0px;
  }

  .md\:mt-\[-80px\] {
    margin-top: -80px;
  }

  .md\:mt-\[4px\] {
    margin-top: 4px;
  }

  .md\:mt-\[50px\] {
    margin-top: 50px;
  }

  .md\:block {
    display: block;
  }

  .md\:grid {
    display: grid;
  }

  .md\:hidden {
    display: none;
  }

  .md\:h-\[383px\] {
    height: 383px;
  }

  .md\:h-\[619px\] {
    height: 619px;
  }

  .md\:h-\[7px\] {
    height: 7px;
  }

  .md\:w-1\/2 {
    width: 50%;
  }

  .md\:w-\[150\%\] {
    width: 150%;
  }

  .md\:w-\[156px\] {
    width: 156px;
  }

  .md\:w-\[176px\] {
    width: 176px;
  }

  .md\:w-\[254px\] {
    width: 254px;
  }

  .md\:w-\[290px\] {
    width: 290px;
  }

  .md\:w-\[364px\] {
    width: 364px;
  }

  .md\:w-\[7px\] {
    width: 7px;
  }

  .md\:w-fit {
    width: -moz-fit-content;
    width: fit-content;
  }

  .md\:w-full {
    width: 100%;
  }

  .md\:max-w-\[1920px\] {
    max-width: 1920px;
  }

  .md\:max-w-\[380px\] {
    max-width: 380px;
  }

  .md\:max-w-\[560px\] {
    max-width: 560px;
  }

  .md\:max-w-\[571px\] {
    max-width: 571px;
  }

  .md\:max-w-\[700px\] {
    max-width: 700px;
  }

  .md\:max-w-full {
    max-width: 100%;
  }

  .md\:-translate-y-1\/4 {
    --tw-translate-y: -25%;
    transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
  }

  .md\:grid-cols-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .md\:grid-cols-3 {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .md\:flex-row {
    flex-direction: row;
  }

  .md\:items-center {
    align-items: center;
  }

  .md\:gap-0 {
    grid-gap: 0px;
    gap: 0px;
  }

  .md\:gap-6 {
    grid-gap: 1.5rem;
    gap: 1.5rem;
  }

  .md\:gap-\[20px\] {
    grid-gap: 20px;
    gap: 20px;
  }

  .md\:gap-\[41px\] {
    grid-gap: 41px;
    gap: 41px;
  }

  .md\:gap-\[57px\] {
    grid-gap: 57px;
    gap: 57px;
  }

  .md\:gap-\[74px\] {
    grid-gap: 74px;
    gap: 74px;
  }

  .md\:rounded-\[15px\] {
    border-radius: 15px;
  }

  .md\:bg-\[linear-gradient\(180deg\2c \#FDFDFD_0\%\2c \#E4E4E4_100\%\)\] {
    background-image: linear-gradient(180deg,#FDFDFD 0%,#E4E4E4 100%);
  }

  .md\:bg-\[45\%_0\] {
    background-position: 45% 0;
  }

  .md\:p-\[36px\] {
    padding: 36px;
  }

  .md\:px-0 {
    padding-left: 0px;
    padding-right: 0px;
  }

  .md\:py-\[15px\] {
    padding-top: 15px;
    padding-bottom: 15px;
  }

  .md\:pb-7 {
    padding-bottom: 1.75rem;
  }

  .md\:pr-\[40px\] {
    padding-right: 40px;
  }

  .md\:text-\[12px\] {
    font-size: 12px;
  }

  .md\:text-\[16px\] {
    font-size: 16px;
  }

  .md\:text-\[20px\] {
    font-size: 20px;
  }

  .md\:text-\[25px\] {
    font-size: 25px;
  }

  .md\:text-\[50px\] {
    font-size: 50px;
  }

  .md\:text-sm {
    font-size: 0.875rem;
    line-height: 1.25rem;
  }

  .md\:leading-\[67px\] {
    line-height: 67px;
  }

  .md\:\~md\/lg\:\~max-h-\[160px\]\/\[220px\] {
    max-height: clamp(160px,82.94px + 10.03vw,220px)/* fluid from 160px at 768px to 220px at 1366px */;
  }

  .md\:\~md\/lg\:\~w-\[330px\]\/\[777px\] {
    width: clamp(330px,-244.07px + 74.75vw,777px)/* fluid from 330px at 768px to 777px at 1366px */;
  }

  .md\:\~md\/lg\:\~px-\[24px\]\/\[100px\] {
    padding-left: clamp(24px,-73.61px + 12.71vw,100px)/* fluid from 24px at 768px to 100px at 1366px */;
    padding-right: clamp(24px,-73.61px + 12.71vw,100px)/* fluid from 24px at 768px to 100px at 1366px */;
  }
}

@media (min-width: 1366px) {

  .lg\:left-\[257px\] {
    left: 257px;
  }

  .lg\:left-\[initial\] {
    left: initial;
  }

  .lg\:right-\[329px\] {
    right: 329px;
  }

  .lg\:top-\[261px\] {
    top: 261px;
  }

  .lg\:mb-\[44px\] {
    margin-bottom: 44px;
  }

  .lg\:mt-0 {
    margin-top: 0px;
  }

  .lg\:mt-\[39px\] {
    margin-top: 39px;
  }

  .lg\:mt-\[74px\] {
    margin-top: 74px;
  }

  .lg\:flex {
    display: flex;
  }

  .lg\:hidden {
    display: none;
  }

  .lg\:h-\[422px\] {
    height: 422px;
  }

  .lg\:h-\[67px\] {
    height: 67px;
  }

  .lg\:h-\[76px\] {
    height: 76px;
  }

  .lg\:max-h-\[40px\] {
    max-height: 40px;
  }

  .lg\:max-h-\[58px\] {
    max-height: 58px;
  }

  .lg\:max-h-\[658px\] {
    max-height: 658px;
  }

  .lg\:w-\[76px\] {
    width: 76px;
  }

  .lg\:w-fit {
    width: -moz-fit-content;
    width: fit-content;
  }

  .lg\:w-full {
    width: 100%;
  }

  .lg\:max-w-\[40px\] {
    max-width: 40px;
  }

  .lg\:max-w-\[450px\] {
    max-width: 450px;
  }

  .lg\:max-w-\[58px\] {
    max-width: 58px;
  }

  .lg\:grow {
    flex-grow: 1;
  }

  .lg\:translate-y-\[40\%\] {
    --tw-translate-y: 40%;
    transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y));
  }

  .lg\:grid-cols-4 {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .lg\:flex-row {
    flex-direction: row;
  }

  .lg\:items-start {
    align-items: flex-start;
  }

  .lg\:justify-between {
    justify-content: space-between;
  }

  .lg\:gap-0 {
    grid-gap: 0px;
    gap: 0px;
  }

  .lg\:gap-2 {
    grid-gap: 0.5rem;
    gap: 0.5rem;
  }

  .lg\:gap-20 {
    grid-gap: 5rem;
    gap: 5rem;
  }

  .lg\:gap-3 {
    grid-gap: 0.75rem;
    gap: 0.75rem;
  }

  .lg\:gap-\[15px\] {
    grid-gap: 15px;
    gap: 15px;
  }

  .lg\:gap-\[74px\] {
    grid-gap: 74px;
    gap: 74px;
  }

  .lg\:gap-\[81px\] {
    grid-gap: 81px;
    gap: 81px;
  }

  .lg\:gap-x-\[112px\] {
    grid-column-gap: 112px;
    -moz-column-gap: 112px;
         column-gap: 112px;
  }

  .lg\:gap-y-\[60px\] {
    grid-row-gap: 60px;
    row-gap: 60px;
  }

  .lg\:rounded-\[15px\] {
    border-radius: 15px;
  }

  .lg\:rounded-\[30px\] {
    border-radius: 30px;
  }

  .lg\:border-b {
    border-bottom-width: 1px;
  }

  .lg\:border-none {
    border-style: none;
  }

  .lg\:border-b-black\/20 {
    border-bottom-color: rgb(28 28 28 / 0.2);
  }

  .lg\:bg-\[\#020202\] {
    --tw-bg-opacity: 1;
    background-color: rgb(2 2 2 / var(--tw-bg-opacity, 1));
  }

  .lg\:bg-\[\#F5F5F5\] {
    --tw-bg-opacity: 1;
    background-color: rgb(245 245 245 / var(--tw-bg-opacity, 1));
  }

  .lg\:p-\[30px\] {
    padding: 30px;
  }

  .lg\:px-\[18\.5px\] {
    padding-left: 18.5px;
    padding-right: 18.5px;
  }

  .lg\:py-\[17px\] {
    padding-top: 17px;
    padding-bottom: 17px;
  }

  .lg\:pt-0 {
    padding-top: 0px;
  }

  .lg\:text-\[16px\] {
    font-size: 16px;
  }

  .lg\:text-base {
    font-size: 1rem;
    line-height: 1.5rem;
  }

  .lg\:\~lg\:\~px-\[100px\]\/\[150px\] {
    padding-left: clamp(100px,-23.29px + 9.03vw,150px)/* fluid from 100px at 1366px to 150px at 1920px */;
    padding-right: clamp(100px,-23.29px + 9.03vw,150px)/* fluid from 100px at 1366px to 150px at 1920px */;
  }
}</style>

	<!-- Canonical -->
	<?php
	$ws_uri_parts = explode('?', $_SERVER['REQUEST_URI'], 2);
	if(!empty($generator_pages_settings) && !empty($REQUEST_URI_STR))
	{
		$ws_uri_parts = explode('?', $REQUEST_URI_STR, 2);//Получаем актуальный адрес из генератора страницы
	}
	$canonical_url = $DP_Config->domain_path;
	if($ws_uri_parts[0] != '/')
	{
		$ws_uri_parts = explode('/', $ws_uri_parts[0], 2);
		$canonical_url .= $ws_uri_parts[1];
	}
	?>
	<link rel="canonical" href="<?php echo $canonical_url; ?>"/>

	<link href="/favicon.ico" rel="shortcut icon"/>

	
    <!-- CSS -->
	<link href="assets/css/style_all.css?v=<?=(int)$DP_Template->data_value->version;?>" rel="stylesheet" type="text/css" title="default"/>
	
	<link href="css/catalogue/catalogue.css?v=<?= $DP_Config->cache_version ;?>" rel="stylesheet" type="text/css"/>
	<link href="/modules/slider/css/style.css?v=<?= $DP_Config->cache_version ;?>" rel="stylesheet" type="text/css"/>
	
	<link href="css/astself.css?v=<?= $DP_Config->cache_version ;?>" rel="stylesheet" type="text/css"/>

	<?php
	if( ! $DP_Content->main_flag || isset($_COOKIE["session"])){
	?>
	<!-- JS -->
	<script src="assets/js/vendors.js"></script>
	<?php
	}else{
	?>
	<script src="assets/js/vendors_main.js"></script>
	<?php
	}
	?>

	<docpart type="head" name="head" />
	
	<?php
	if( ! $DP_Content->main_flag ){
	?>
	<link rel="stylesheet" href="css/docpart/style.css?v=<?= $DP_Config->cache_version ;?>" type="text/css" />
	<script src="/lib/jQuery_ui/jquery-ui.js"></script>
	<link href="/lib/jQuery_ui/jquery-ui.css" rel="stylesheet">
	<?php
	}
	?>

	<?php require_once($_SERVER["DOCUMENT_ROOT"] . "/templates/nero/schema.php"); ?>

	<script src="/templates/assets/plugins/fancyapps/fancybox/fancybox.umd.js"></script>
	<link rel="stylesheet" href="/templates/assets/plugins/fancyapps/fancybox/fancybox.css" />
	<link rel="stylesheet" href="/templates/assets/plugins/fancyapps/fancybox/fancybox.custom.css" />

	<link rel="stylesheet" href="/lib/listree/listree.min.css"/>
	<script src="/lib/listree/listree.umd.min.js"></script>

</head>
<body>


<?php
if(isset($_COOKIE["session"])){
?>
<!-- Preloader -->
<div id="preloader" class="">
    <div id="status">&nbsp;</div>
</div>
<?php
}
?>


<div class="container">
<?php
require_once($_SERVER["DOCUMENT_ROOT"]."/content/general/actions_alert.php");//Вывод сообщений о результатах выполнения действий
?>
</div>



<?php
if(!empty($DP_Template->data_value->message_header)){
?>
<div class="alert alert-info" style="background-color: #f5f5f5; border: solid 1px #ddd; margin: 0; border-left: 0; border-right: 0; border-top: 0;">
	<div class="container">
		<h4><strong><i class="fa fa-bullhorn"></i> Объявление</strong></h4>
		<div><?=$DP_Template->data_value->message_header;?></div>
	</div>
</div>
<?php
}
?>

<header class="hidden-xs">
    <div class="top-menu-line" style="background: <?=$DP_Template->data_value->top_menu_color;?>;">
		<div class="container">
			<table>
				<tr>
					<td>
						<nav class="navbar navbar-default navbar-header-full yamm navbar-static-top" role="navigation">
							<docpart type="module" name="top_menu" />
						</nav>
					</td>
					<td>
						<?php
						//Баланс покупателя
						if(DP_User::getUserId() > 0)
						{
						?>
							<!-- Модуль индикации непросмотренных сообщений -->
							<div id="not_viewed_msg" class="new-header-user-box" style="display:none;">
								<a href="/shop/orders?read=0">
									<i class="fa fa-envelope"></i>
									<small><span id="not_viewed_msg_count"></span></small>
								</a>
								<script>
									//Функция обновления информации о количестве непрочитанных сообщений
									function update_cnt_not_viewed_msg()
									{
										jQuery.ajax({
											type: "POST",
											async: true,
											url: "/content/shop/order_process/ajax_get_cnt_not_viewed_msg.php?csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
											dataType: "json",//Тип возвращаемого значения
											success: function(answer)
											{
												if(answer.status == 1)
												{
													if(answer.count > 0){
														document.getElementById("not_viewed_msg_count").innerHTML = answer.count;
														document.getElementById("not_viewed_msg").style.display = 'inline-block';
													}else{
														document.getElementById("not_viewed_msg").style.display = 'none';
													}
												}else{
													document.getElementById("not_viewed_msg").style.display = 'none';
												}
											}
										});
									}
									update_cnt_not_viewed_msg();//Запрос при загрузке страницы
									//Запускаем запросы непросмотренных сообщений
									var timerId_cnt_not_viewed_msg = setInterval(function() {
										update_cnt_not_viewed_msg();
									}, 400000);
								</script>
							</div>
							
							<!-- Модуль индикации непросмотренных сообщений по VIN запросам -->
							<div id="not_viewed_msg_vin" class="new-header-user-box" style="display:none;">
								<a href="/requests">
									<i class="fa fa-rocket"></i>
									<small><span id="header_vin_count"></span></small>
								</a>
							</div>
							<script>
								//Функция обновления информации по корзине
								function update_cnt_not_viewed_msg_vin()
								{
									jQuery.ajax({
										type: "POST",
										async: true,
										url: "/content/requests/ajax_get_vin_info.php?csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
										dataType: "json",
										success: function(answer){
											if(answer.count > 0){
												document.getElementById("header_vin_count").innerHTML = answer.count;
												document.getElementById("not_viewed_msg_vin").style.display = 'inline-block';
											}else{
												document.getElementById("not_viewed_msg_vin").style.display = 'none';
											}
										}
									});
								}

								update_cnt_not_viewed_msg_vin();//Запрос при загрузке страницы
								//Запускаем запросы непросмотренных сообщений
								var timerId_cnt_not_viewed_msg_vin = setInterval(function() {
									update_cnt_not_viewed_msg_vin();
								}, 400000);
							</script>
							
							<!-- Модуль индикации непросмотренных сообщений по возвратам -->
							<div id="not_viewed_msg_returns" class="new-header-user-box" style="display:none;">
								<a href="/shop/returns/returns_list?read=0">
									<i class="fa fa-reply"></i>
									<small><span id="not_viewed_msg_count_returns"></span></small>
								</a>
								<script>
									//Функция обновления информации о количестве непрочитанных сообщений
									function update_cnt_not_viewed_msg_returns()
									{
										jQuery.ajax({
											type: "POST",
											async: true,
											url: "/content/shop/order_process/ajax_get_cnt_not_viewed_msg.php?returns=1&csrf_guard_key=<?php echo $user_session["csrf_guard_key"]; ?>",
											dataType: "json",//Тип возвращаемого значения
											success: function(answer)
											{
												if(answer.status == 1)
												{
													if(answer.count > 0){
														document.getElementById("not_viewed_msg_count_returns").innerHTML = answer.count;
														document.getElementById("not_viewed_msg_returns").style.display = 'inline-block';
													}else{
														document.getElementById("not_viewed_msg_returns").style.display = 'none';
													}
												}else{
													document.getElementById("not_viewed_msg_returns").style.display = 'none';
												}
											}
										});
									}
									update_cnt_not_viewed_msg_returns();//Запрос при загрузке страницы
									//Запускаем запросы непросмотренных сообщений
									var timerId_cnt_not_viewed_msg_returns = setInterval(function() {
										update_cnt_not_viewed_msg_returns();
									}, 400000);
								</script>
							</div>
							
							<div class="new-header-user-box">
								<a href="/shop/balans" class="user_balance">
									<i><span class="balance_indicator"><?=$currency_indicator;?></span></i>
									<span class="balance_text">
										<?php
										$stmt = $db_link->prepare('SELECT *,( IFNULL((SELECT SUM(`amount`) FROM `shop_users_accounting` WHERE `user_id` = :user_id AND `income`=1 AND `active` = 1), 0) - IFNULL((SELECT SUM(`amount`) FROM `shop_users_accounting` WHERE `user_id` = :user_id AND `income`=0 AND `active` = 1),0) ) AS `balance` FROM `shop_users_accounting` WHERE `user_id` = :user_id AND `active` = 1;');
										$stmt->bindValue(':user_id', DP_User::getUserId());
										$stmt->execute();
										$balance_record = $stmt->fetch(PDO::FETCH_ASSOC);
										if($balance_record !== false){
											$balance = (float) $balance_record["balance"];
										}else{
											$balance = 0;
										}
										$balance = number_format($balance, 2, '.', ' ');
										echo $balance;
										?>
									</span>
								</a>
							</div>
							
						<?php
						}
						?>
						
						
						<div class="new-header-user-box dropdown" id="loginDropdown">
							<?php
							$user_tab_caption = "Войти";
							$user_tab_icon = '<i class="fa fa-sign-in" aria-hidden="true"></i> ';
							if( DP_User::getUserId() != 0 )
							{
								$userProfile = DP_User::getUserProfile();
								$user_tab_caption = $userProfile["name"]." ".$userProfile["surname"];
								$user_tab_icon = '<i class="fa fa-user" aria-hidden="true"></i> ';
							}
							?>
							<span class="dropdown-toggle" data-toggle="dropdown">
								<a><?php echo $user_tab_icon . $user_tab_caption; ?></a>
							</span>
							<div class="dropdown-menu dropdown-menu-right dropdown-login-box animated flipCenter" id="onDropDownProc">
								<?php
								$login_form_postfix = "header_top_tab";
								require($_SERVER["DOCUMENT_ROOT"]."/modules/login/login_form_general.php");
								?>
							</div>
						</div>

						<script>
							$('#loginDropdown').on('hide.bs.dropdown', function (event) {
								if (document.querySelector('#onDropDownProc').contains(window.event.target)) {
									event.stopImmediatePropagation()
									return false;
								}
							});
						</script>
						
						
						<?php
						if( ((int) DP_User::getUserId() == 0) && ((int) $DP_Config->simple_register_available == 0) )
						{
						?>
						<div class="new-header-user-box">
							<a href="/users/registration"><i class="fa fa-user-plus" aria-hidden="true"></i> Регистрация</a>
						</div>
						<?php
						}
						?>
						
					</td>
				</tr>
			</table>
		</div>
	</div>
	

	
	<div class="logo-line" style="background: <?=$DP_Template->data_value->header_color;?>;">
		<div class="container">
			<div class="table-group">
				
				<div class="table-control">
					<a class="header-logo" href="<?php echo $DP_Config->domain_path; ?>">
						<img src="<?=$DP_Template->data_value->logo_file;?>?v=<?=(int)$DP_Template->data_value->version;?>" alt="logotype"/>
					</a>
				</div>
				
				<div class="table-control text-right">
					<div class="geo-point-box text-left">
						<?php
						$geo_point_class = 'hidden';
						$query_geo = $db_link->prepare("SELECT `activated` FROM `modules` WHERE `id` = ?;");
						$query_geo->execute( array(38) );
						$module_geo = $query_geo->fetch();
						if($module_geo['activated'] == 1)
						{
							$geo_point_class = '';
						}
						?>
						<div class="<?=$geo_point_class;?>">
							<table>
								<tr>
									<td><i class="fa fa-location-arrow" aria-hidden="true"></i></td>
									<td><span><docpart type="module" name="geo_point" /></span></td>
								</tr>
							</table>
						</div>
						<?php
						if($module_geo['activated'] == 0)
						{
						?>
							<table>
								<tr>
									<td><i class="fa fa-location-arrow" aria-hidden="true"></i></td>
									<td><span><?=trim($customer_office_info['city']).'<br/>'.trim($customer_office_info['address']);?></span></td>
								</tr>
							</table>
						<?php
						}
						?>
					</div>
				</div>
				
				<div class="table-control text-right">
					<div class="timetable-box text-left">
					<table>
						<tr>
							<td><i class="fa fa-clock-o" aria-hidden="true"></i></td>
							<td><span><?=trim(html_entity_decode($customer_office_info['timetable']));?></span></td>
						</tr>
					</table>
					</div>
				</div>
				
				<div class="table-control text-right">
					<?php 
						//Несколько телефонов
						$office_phones = explode(",", $customer_office_info['phone']);
					?>
					<?php if(!empty($office_phones)) : ?>

						<div class="header-phone-box">
						<?php foreach ($office_phones as $office_phone) : ?>
							<a href="tel:<?=str_replace(array(' ','-','(',')'),'',trim($office_phone));?>" class="phone call-me"><?=trim($office_phone);?></a>
						<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<div class="header-call-box"><a href="/zapros-prodavczu">Заказать обратный звонок</a></div>
				</div>
				
			</div>
		</div>
	</div>
	


	<div class="schearch-line">
		<div class="container">
			<div class="row">
				<div class="col-sm-7 col-md-8">
					<table>
						<tr>
							<td>
								<a class="header-home-btn" href="/"><i class="fa fa-home" aria-hidden="true"></i></a>
								
								<?php
								$stmt = $db_link->prepare('SELECT COUNT(`id`) AS `count_id` FROM `shop_catalogue_categories` WHERE `published_flag` = ? AND `parent` = ?;');
								$stmt->execute(array(1,0));
								$check_categories_exist_record = $stmt->fetch(PDO::FETCH_ASSOC);
								if( $check_categories_exist_record["count_id"] > 0 )
								{
								?>
								<a class="header-cat-btn" onClick="showCatalogMenu();"><i class="fa fa-bars" aria-hidden="true"></i> Каталог <span class="hidden-sm">товаров</span></a>
								<?php
								}
								?>
							</td>
							<td class="search-table-td">
								<div class="header-search-box">
									<div class="dropdown">
										<span class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
										<ul class="dropdown-menu dropdown-menu-left dropdown-login-box animated flipCenter">
											<li><a href="javascript:void(0);" onClick="change_header_search_form(1);">Поиск по артикулу</a></li>
											<li><a href="javascript:void(0);" onClick="change_header_search_form(2);">Поиск по наименованию</a></li>
										</ul>
									</div>
									<?php
									$header_search_form_1_hidden = '';
									$header_search_form_2_hidden = 'hidden';
									if( $DP_Content->content_type == "category" || $DP_Content->url =="shop/search" )
									{
										$header_search_form_1_hidden = 'hidden';
										$header_search_form_2_hidden = '';
									}
									?>
									<form action="/shop/part_search" method="GET" class="header_search_form_1 <?=$header_search_form_1_hidden;?>">
										<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
										<div class="input-group">
											<input value="<?=$value_for_input_search;?>" type="text" class="form-control" placeholder="Поиск по артикулу" name="article" />
											<span class="input-group-btn">
												<button class="btn btn-ar btn-primary" type="submit">Поиск</button>
											</span>
										</div>
									</form>
									<form action="/shop/search" method="GET" class="header_search_form_2 <?=$header_search_form_2_hidden;?>">
										<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
										<div class="input-group">
											<input value="<?=$value_for_input_search_string;?>" type="text" class="form-control" placeholder="По каталогу наличия" name="search_string" />
											<span class="input-group-btn">
												<button class="btn btn-ar btn-primary" type="submit">Поиск</button>
											</span>
										</div>
									</form>
								</div>
							</td>
						</tr>
					</table>
				</div>
				
				<div class="col-sm-5 col-md-4">
					<div class="menu-box">
						
						<div class="menu-box-item">
							<a title="Заказы" href="/shop/orders" class="orders-i">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#orders-i"></use></svg>
							</a>
						</div>
						
						<div class="menu-box-item">
							<a title="Сравнения" href="/shop/sravneniya">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#compare-i"></use></svg>
							</a>
						</div>
						
						<div class="menu-box-item">
							<a title="Закладки" href="/shop/zakladki">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#bookmarks-i"></use></svg>
							</a>
						</div>
						
						<div class="menu-box-item">
							<a title="Гараж" href="/garazh">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#garage-i"></use></svg>
							</a>
						</div>
						
						<div class="menu-box-item">
							<a title="Баланс" href="/shop/balans">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#balance-i"></use></svg>
							</a>
						</div>
						
						<div class="menu-box-item">
							<a title="Корзина" href="/shop/cart">
								<svg class="menu-box-icon svg-icon"><use xlink:href="/templates/nero/img/menu-i.svg#cart-i"></use></svg>
								<span class="" id="header_cart_items_count"></span>
							</a>
						</div>
						
					</div>
				</div>
			</div>
		</div>
		<div id="dp_menu">
			<div class="container">
				<div class="vertical-tabs-right">
					<?php
					include($_SERVER["DOCUMENT_ROOT"]."/modules/shop/catalogue/dp_menu.php");
					?>
				</div>
			</div>
		</div>
	</div>
</header>

<!-- header box for mobile -->
<div class="header-box-mobile hidden-sm hidden-md hidden-lg">
	<nav class="navbar navbar-default navbar-header-full yamm navbar-static-top" role="navigation">
		<div class="container">
			<div class="navbar-header">
				<a id="ar-brand" class="logo_min" href="<?php echo $DP_Config->domain_path; ?>">
					<img src="<?=$DP_Template->data_value->logo_file;?>?v=<?=(int)$DP_Template->data_value->version;?>" alt="logotype" />
				</a>
				
				<?php 
					//Несколько телефонов
					$office_phones = explode(",", $customer_office_info['phone']);
				?>
				<?php if(!empty($office_phones)) : ?>
						<a class="mobile-box-phone" href="tel:<?=str_replace(array(' ','-','(',')'),'',trim($office_phones[0]));?>"><?=trim($office_phones[0]);?></a>
				<?php endif; ?>
				<button type="button" class="navbar-toggle header_fa_user_btn" data-toggle="collapse" data-target="#bs-example-navbar-collapse-2"><i class="fa fa-user"></i></button>
				
				<button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"><i class="fa fa-bars"></i></button>
			</div>
			
			<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
				<docpart type="module" name="top_menu_catalog" />
				<docpart type="module" name="top_menu" />
			</div>
			
			<div class="row">
				<div class="collapse" id="bs-example-navbar-collapse-2">
				<div class="header-user-box">
					<div class="new-header-user-box">
						<?php
						if($module_geo['activated'] == 1)
						{
						?>
						<div class="geo-point-user-box" onclick="openPopupWindow_CityList();">
							<table>
								<tr>
									<td class="geo-td-icon"><i class="fa fa-location-arrow" aria-hidden="true"></i></td>
									<td class="geo-td-text"><span><?=trim($customer_office_info['city']).'<br/>'.trim($customer_office_info['address']);?></span></td>
								</tr>
							</table>
						</div>
						<?php
						}
						//Единый механизм формы авторизации
						$login_form_postfix = "header_top_tab_mob";
						require($_SERVER["DOCUMENT_ROOT"]."/modules/login/login_form_general.php");
						?>
					</div>
				</div>
				</div>
			</div>
		</div>
	</nav>
	
	<div class="col-xs-12 mobile-search-div">
		<table>
			<tr>
				<td>
					<div class="header-search-box">
						<div class="dropdown">
							<span class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-chevron-down" aria-hidden="true"></i></span>
							<ul class="dropdown-menu dropdown-menu-left dropdown-login-box animated flipCenter">
								<li><a href="javascript:void(0);" onClick="change_header_search_form(1);">Поиск по артикулу</a></li>
								<li><a href="javascript:void(0);" onClick="change_header_search_form(2);">Поиск по наименованию</a></li>
							</ul>
						</div>
						<form action="/shop/part_search" method="GET" class="header_search_form_1 <?=$header_search_form_1_hidden;?>">
							<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
							<div class="input-group">
								<input value="<?=$value_for_input_search;?>" type="text" class="form-control" placeholder="Поиск по артикулу" name="article" />
								<span class="input-group-btn">
									<button class="btn btn-ar" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
								</span>
							</div>
						</form>
						<form action="/shop/search" method="GET" class="header_search_form_2 <?=$header_search_form_2_hidden;?>">
							<input type="hidden" name="csrf_guard_key" value="<?php echo $user_session["csrf_guard_key"]; ?>" />
							<div class="input-group">
								<input value="<?=$value_for_input_search_string;?>" type="text" class="form-control" placeholder="По каталогу наличия" name="search_string" />
								<span class="input-group-btn">
									<button class="btn btn-ar" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
								</span>
							</div>
						</form>
					</div>
				</td>
				<td>
					<a href="/shop/cart" class="header-cart-box">
						<i class="fa fa-shopping-cart" aria-hidden="true"></i>
						<span class="" id="header_cart_items_count_mobile"></span>
					</a>
				</td>
			</tr>
		</table>
	</div>
</div>
<div class="row"></div>
<!-- end header box for mobile -->

<?php
if($DP_Content->main_flag)
{
?>
<div class="slider-line">
<div class="<?= $mainContent_container_class ;?>">
<div class="row">

	<div class="row"></div>
	<div class="<?=(!empty($DP_Template->data_value->banner_name_1))?'col-md-8 col-lg-8':'col-lg-12';?>">
		<?php
		//Подключение встроенного слайдера с редактором из ПУ
		require_once($_SERVER["DOCUMENT_ROOT"]."/modules/slider/slider.php");
		?>
	</div>
	
	<div class="<?=(!empty($DP_Template->data_value->banner_name_1))?'col-md-4 col-lg-4':'hidden';?>">
		<div class="row">
			<div class="col-sm-6 col-md-12 col-lg-12">
				<a href="<?=$DP_Template->data_value->banner_url_1;?>" class="cat-tile cat-tile-img-1">
					<span class="cat-tile-text">
					<?=$DP_Template->data_value->banner_name_1;?>
					</span>
				</a>
			</div>
			<div class="col-sm-6 col-md-12  col-lg-12">
				<a href="<?=$DP_Template->data_value->banner_url_2;?>" class="cat-tile cat-tile-img-2">
					<span class="cat-tile-text">
					<?=$DP_Template->data_value->banner_name_2;?>
					</span>
				</a>
			</div>
		</div>
	</div>
	
</div>
</div>
</div>
<?php
}
?>

<?php
if($DP_Content->main_flag)
{
?>
<div class="slider-line tile-line-box" style="background: <?=$DP_Template->data_value->ucats_line_bg;?>;">
<div class="<?= $mainContent_container_class ;?>">
<div class="row">

	<?php
	if($DP_Config->ucats_shiny != '' || 
	$DP_Config->ucats_disks != '' || 
	$DP_Config->ucats_accessories != '' || 
	$DP_Config->ucats_to != '' || 
	$DP_Config->ucats_oil != '' || 
	$DP_Config->ucats_akb != '' || 
	$DP_Config->ucats_caps != '' || 
	$DP_Config->ucats_bolty != '')
	{
	?>
		<div class="tile-line">
		<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 tile_box">
		

		<section class="x-ident ~/md:~mt-[30px]/[120px]">
	<div class="title ~mb-[30px]/[50px]">Каталог</div>
	<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 ~/md:~gap-[10px]/[20px]">
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">
					Масла<br />
					и&nbsp;технические<br />
					жидкости
				</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/oil.png" alt="Масла<br/> и&nbsp;технические<br/> жидкости" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">Запчасти для ТО</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/spare-parts.png" alt="Запчасти для ТО" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">Щетки стеклоочистителя</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/brush.png" alt="Щетки стеклоочистителя" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">Автолампы</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/lamp.png" alt="Автолампы" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">Автохимия и косметика</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/chemical.png" alt="Автохимия и косметика" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">Аккумуляторы</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/accumulator.png" alt="Аккумуляторы" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div
			class="bg-[#F1F1F1] bg-[url(/images/catalog/card-bg.png)] bg-contain bg-right bg-no-repeat w-full aspect-square max-h-[270px] ~/md:~rounded-[15px]/[30px] box-border ~/md:~p-[10px]/[20px] relative overflow-hidden cursor-pointer group"
		>
			<div class="absolute w-full h-full top-0 left-0 px-5 pb-2 flex flex-wrap items-end content-end justify-end bg-[#0A4ABFAD] text-white z-[5] opacity-0 fine:group-hover:opacity-100 transition-all duration-200">
				<ul class="flex flex-wrap items-end content-end justify-end gap-2">
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Масла (20)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Тормозные жидкости (2)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Смазки (5)</li>
					<li class="text-xs leading-[20px] inline whitespace-nowrap">Охлаждающие жидкости (10)</li>
				</ul>
				<div class="text-xs leading-[20px] font-bold">Смотреть все</div>
			</div>
			<div class="flex justify-between gap-3 items-start z-10 relative fine:group-hover:text-white duration-200 transition-colors">
				<div class="~/md:~text-[12px]/[20px]">
					<a href="/shop/katalogi-ucats/kolesnye-diski">
						Шины и диски</a>
					</div>
				<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="mt-[0.3em] ~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-blue fine:group-hover:text-white shrink-0 transition-colors">
					<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</div>
			<img src="/images/catalog/tire.png" alt="Шины и диски" class="max-h-[220px] sm:~sm/md:~max-h-[100px]/[260px] md:~md/lg:~max-h-[160px]/[220px] absolute right-0 bottom-0 object-contain" />
		</div>
		<div class="bg-blue w-full aspect-square max-h-[270px] ~/md:~rounded-[20px]/[30px] box-border flex gap-[10px] items-center justify-center text-white ~/md:~text-[12px]/[20px] cursor-pointer">
			<span>Смотреть все</span>
			<svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg" class="~/md:~w-[10px]/[15px] ~/md:~h-[10px]/[15px] text-white shrink-0">
				<path d="M0.841641 10.6066H22.0548M22.0548 10.6066L12.3321 0.883883M22.0548 10.6066L12.3321 20.3293" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"></path>
			</svg>
		</div>
	</div>
</section>

			
			<?php
			if( $DP_Config->ucats_shiny != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/shiny" class="tile tile-img-3">
						<span class="tile-text">
						Шины
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_disks != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/kolesnye-diski" class="tile tile-img-4">
						<span class="tile-text">
						Диски
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_accessories != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/avtoaksessuary" class="tile tile-img-5">
						<span class="tile-text">
						Аксессуары
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_oil != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/avtoximiya" class="tile tile-img-6">
						<span class="tile-text">
						Автохимия
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_akb != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/akkumulyatory" class="tile tile-img-7">
						<span class="tile-text">
						Аккумуляторы
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_caps != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/kolpaki" class="tile tile-img-8">
						<span class="tile-text">
						Колпаки
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_bolty != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/kolesnye-gajki-bolty-prostavki" class="tile tile-img-9">
						<span class="tile-text">
						Болты, гайки
						</span>
					</a>
				</div>
				<?php
			}
			if( $DP_Config->ucats_to != '' )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-3">
					<a href="/shop/katalogi-ucats/katalog-texnicheskogo-obsluzhivaniya" class="tile tile-img-10">
						<span class="tile-text">
						Каталог ТО
						</span>
					</a>
				</div>
				<?php
			}
			/*
			if( true )
			{
				?>
				<div class="col-xs-6 col-sm-4 col-md-4 col-lg-2">
					<a href="/katalog-lamp" class="tile tile-img-11">
						<span class="tile-text">
						Каталог ламп
						</span>
					</a>
				</div>
				<?php
			}
			*/
			?>
		</div>
		</div>
		</div>
		<?php
	}
	?>
</div>
</div>
</div>
<?php
}
?>

<?php
if($DP_Content->main_flag)
{
	//API UCatalog
	?>

	<div class="<?= $mainContent_container_class ;?>">
		<?php require_once($_SERVER["DOCUMENT_ROOT"]."/api/UCatalog/ucatalog_index.php"); ?>
	</div>

	<?php

	//Секция "Отправить запрос продавцу"
	if(isset($DP_Config->section_send_request) && $DP_Config->section_send_request)
	{
		echo '<br/>';
		require_once($_SERVER["DOCUMENT_ROOT"]."/content/general_pages/vin_zapros/section_vin_request.php");
	}
}
?>

<?php if(!empty($DP_Content->service_data['article']) || !empty($DP_Content->service_data['manufacturer'])) : ?>
	<div id="ApiStoragesLogsContainer" class="apiStorages__logs">
		<div class="apiStorages__mainContent">
			<div class="apiStorages__title">
				<span>Статистика опроса</span>
			</div>

			<div  class="apiStorages__listContainer">
				<ul id="apiStorages__list" class="listree apiStorages__list"></ul>
			</div>
		</div>

		<div class="apiStorages__buttonContainer" onclick="showApiStoragesLogs()">
			<span class="apiStorages__buttonContent">Опрос складов</span>
		</div>
	</div>
<?php endif; ?>

<div id="sb-site">
<div class="boxed">

<?php
if( ! $DP_Content->main_flag)
{
?>
<div class="main-header">
	<div class="<?= $mainContent_container_class ;?>">
		<div class="row">
			<div class="col-sm-12">
				<h1 class="page-title"><?php echo $DP_Content->value; ?></h1>
			</div>
			<div class="col-sm-12">
				<docpart type="module" name="bread_crumbs" />
			</div>
		</div>
	</div>
</div>
<?php
}
?>

<?php
if( ! isset($product_id) )
{
	$product_id = null;
}
if( $DP_Content->content_type == "category" || $DP_Content->url =="shop/search" || $DP_Content->id == 324 || $DP_Content->id == 326 || $DP_Content->id == 328 || $DP_Content->id == 330 || $DP_Content->id == 332 || $DP_Content->id == 334 || isset( $DP_Content->service_data["sp"] ))
{
	$left_col_class = " class=\"hidden-xs hidden-sm col-md-3\"";
	$right_col_class = " class=\"col-md-9\"";
	$btn_show_hide_left_coll = " class=\"hidden-md hidden-lg\"";
}
else
{
	$left_col_class = " class=\"hidden-xs hidden-sm hidden-md hidden-lg\"";
	$right_col_class = " class=\"col-md-12\"";
	$btn_show_hide_left_coll = " class=\"hidden-xs hidden-sm hidden-md hidden-lg\"";
}

// Для некоторых страниц нужно дополнительно добавить обертку
$add_row_div = 'style="margin:0;"';
if( $product_id > 0 || $DP_Content->content_type == "category" || $DP_Content->id == 298 || $DP_Content->id == 302 || $DP_Content->id == 376 || $DP_Content->id == 385 || $DP_Content->id == 385 || isset($DP_Content->service_data["article_search_chpu"]))
{
	$add_row_div = '';
}
?>

<div class="<?= $mainContent_container_class ;?>">
    <div class="row">
		
		<div <?=$btn_show_hide_left_coll;?>>
			<div class="row" style="margin: 0px 0px 15px 0px;">
			<div class="col-xs-12">
				<a onClick="show_hide_left_coll();" style="text-decoration: none; background-color: #f9f9f9; border: 1px solid #ddd; color: #222; position: relative; padding: 5px 10px;"><i class="fa fa-filter" aria-hidden="true"></i> <span>Отобразить фильтры</span></a>
			</div>
			</div>
			<script>
			function show_hide_left_coll(){
				if ( $('#left_col').hasClass('hidden-xs')) {
					$('#left_col').removeClass('hidden-xs');
					$('#left_col').removeClass('hidden-sm');
				}else{
					$('#left_col').addClass('hidden-sm');
					$('#left_col').addClass('hidden-xs');
				}
			}
			</script>
		</div>
		
		<div <?php echo $left_col_class;?> id="left_col">
			<docpart type="module" name="left_menu" />
		</div>
		
		<div <?php echo $right_col_class;?> id="right_col">
            <div class="row mainContainer" id="Container">
				<?php
				//Получаем дополнительный текст для URL
				$text_before_main = "";//Если текст нужен до основного содержимого
				$text_after_main = "";//Если текст нужен после основного содержимого
				$url = getPageUrl();
				
				$stmt = $db_link->prepare('SELECT * FROM `text_for_url` WHERE `url` = :url;');
				$stmt->bindValue(':url', $url);
				$stmt->execute();
				$url_text_record = $stmt->fetch(PDO::FETCH_ASSOC);
				
				if( $url_text_record != false )
				{
					if($url_text_record["before_main"] == 1)
					{
						$text_before_main = $url_text_record["content"];
					}
					else
					{
						$text_after_main = $url_text_record["content"];
					}
				}
				
				// Дополнительный текст страницы
				if($text_before_main != ''){
					echo "<div class=\"col-lg-12\"><br/>".$text_before_main."</div>";
				}
				?>
				
				<div class="row" <?=$add_row_div;?>>
				<div class="col-lg-12">	
				<docpart type="main" name="main" />
				</div>
				</div>
				
				<?php
				//Отображаем блок новостей на главной
				if($DP_Content->main_flag){
					
					$news_access = 1;
					$root_content = 311;// id корневого материала раздела Новости
					$news_count = 4;// Количество новостей для отображения
					
					// Проверим включен ли модуль новостей
					$query_news_module = $db_link->prepare("SELECT `activated` FROM `modules` WHERE `id` = ?;");
					$query_news_module->execute( array(49) );
					$news_module_row = $query_news_module->fetch();
					if($news_module_row['activated'] == 0)
					{
						$news_access = 0;
					}
					
					// Проверим что корневой материал новостей опубликован
					$stmt = $db_link->prepare('SELECT `published_flag` FROM `content` WHERE `id` = ?;');
					$stmt->execute(array($root_content));
					$news = $stmt->fetch(PDO::FETCH_ASSOC);
					if($news['published_flag'] == 0){
						$news_access = 0;
					}
					
					if($news_access === 1){
						
						$news_arr = array();
						
						//Получаем новости из БД
						$stmt = $db_link->prepare('SELECT `id`, `value`, `time_created`, `description_tag`, `url` FROM `content` WHERE `parent` = :parent AND `published_flag` = 1 ORDER BY `id` DESC LIMIT :limit;');
						$stmt->bindValue(':parent', (int)$root_content);
						$stmt->bindValue(':limit', (int)$news_count, PDO::PARAM_INT);
						$stmt->execute();
						while($news = $stmt->fetch(PDO::FETCH_ASSOC))
						{
							$news_arr[] = $news;
						}
						
						if(!empty($news_arr)){
							?>
							<div class="col-lg-12">
								<h2 class="section-title" onClick="location='/novosti';">Новости</h2>
							</div>
							
							<div class="news_box col-lg-12">
							<div class="row">
							<?php
							foreach($news_arr as $news){
								$news["img"] = '';
								if(file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/news/".$news["id"].".jpg")){
									$news["img"] = "/content/files/news/".$news["id"].".jpg";
								}else if(file_exists($_SERVER["DOCUMENT_ROOT"]."/content/files/news/".$news["id"].".png")){
									$news["img"] = "/content/files/news/".$news["id"].".png";
								}
							?>
								<div class="col-sm-6 col-md-3">
									<div class="news_item_box">
										<a href="<?php echo "/".$news["url"]; ?>">
											<div>
												<?php
												if($news["img"] == ''){
												?>
												<div class="news_item_img"><i style="color: <?=$DP_Template->data_value->news_color;?>; font-size: 85px; padding-top: 33px;" class="fa fa-picture-o" aria-hidden="true"></i></div>
												<?php
												}else{
												?>
												<div class="news_item_img" style="background:url('<?=$news["img"];?>') no-repeat; background-position: center;"></div>
												<?php
												}
												?>
												<div class="news_item_name"><?php echo $news["value"]; ?></div>
												<div class="news_item_text"><?php echo $news["description_tag"]; ?></div>
												<small class="news_item_clock"><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo date("d.m.Y", $news["time_created"]); ?></small>
											</div>
										</a>
									</div>
								</div>
							<?php
							}
							?>
							</div>
							</div>
							<?php
						}
					}
				}
				?>
				
				<?php
				// Дополнительный текст страницы
				if($text_after_main != ''){
					echo "<div class=\"col-lg-12\"><br/>".$text_after_main."</div>";
				}
				?>
				
			</div>
		</div>
	</div>
</div>

<aside id="footer-widgets" style="background: <?=$DP_Template->data_value->footer_bg;?>;">
    <div class="container">
        <div class="row">
			<div class="col-md-7">
               
				<div class="row">
					<div class="col-sm-4">
						<docpart type="module" name="footer-menu-1" />
					</div>
					<div class="col-sm-4">
						<docpart type="module" name="footer-menu-2" />
					</div>
					<div class="col-sm-4">
						<docpart type="module" name="footer-menu-3" />
					</div>
				</div>
				
				<h3 class="footer-widget-title">Отправить запрос</h3>
                <p>Если Вы не нашли нужные запчасти, или Вам требуется помощь в подборе,<br/>отправьте нам запрос - мы Вам поможем</p>
				<div class="input-group">
					<a class="btn btn-block btn-ar btn-primary" href="/zapros-prodavczu">Отправить запрос продавцу</a>
                </div>
				
            </div>
            
			<div class="col-md-1"></div>
            
			<div class="col-md-4">
				<div class="row">
					
					<div class="col-sm-6 col-md-12">
						<h3 class="footer-widget-title">Контакты</h3>
						<div><?='г. '.trim($customer_office_info['city']).' ул. '.trim($customer_office_info['address']);?></div>
						<div><?=trim($customer_office_info['phone']);?></div>
						<div><?=trim($customer_office_info['email']);?></div>
					</div>
					<div class="col-sm-6 col-md-12">
						<h3 class="footer-widget-title">Режим работы</h3>
						<div><?=trim(html_entity_decode($customer_office_info['timetable']));?></div>
					</div>
					
					<?php
					$data_value = (array) $DP_Template->data_value;
					if(!empty($data_value)){
						$pay_arr = array();
						foreach($data_value as $item_data_value_key => $item_data_value){
							if(strpos($item_data_value_key, 'pay_') === 0){
								if($item_data_value == 1){
									$pay_arr[] = str_replace('pay_','',$item_data_value_key);
								}
							}
						}
						if(!empty($pay_arr)){
							?>
							<div class="col-xs-12">
								<h3 class="footer-widget-title">Принимаем к оплате</h3>
								<div style="line-height:1em;">
									<?php
									foreach($pay_arr as $item_pay_name){
									?>
									<div class="footer_pay_box">
										<div class="footer_pay_logo" style="background:url('/content/files/images/icons/pay/<?=$item_pay_name;?>.jpg') no-repeat; background-position:center;"></div>
									</div>
									<?php
									}
									?>
								</div>
							</div>
							<?php
						}
					}
					?>
					
				</div>
            </div>
			
        </div> <!-- row -->
    </div> <!-- container -->
</aside> <!-- footer-widgets -->

<footer id="footer" style="position: relative; background: <?=$DP_Template->data_value->footer_bg;?>;">
	
	<p>&copy; <?php echo date("Y", time()); ?> <?php echo $DP_Config->site_name; ?></p>
	
	<div style="text-align: left; position: absolute; left: 6px; top: 2px;">
		<?php
		//Получаем ссылку на сайт разработчика (если хотите убрать ссылку, то, уберите тег A ниже)
		require_once($_SERVER['DOCUMENT_ROOT'].'/content/general/docpart_href.php');
		?>
		<a class="hidden-xs" title="<?php echo $docpart_title; ?>" target="_blank" href="<?php echo $docpart_href; ?>">
			<img style="background-color: #fff; border-radius: 2px; padding: 0px; position: absolute; top: 5px; left: 0px; height: 35px; border: 1px solid #ccc;" src="img/logo_footer_transparent.png" border="0"/>
		</a>
	</div>

	<div class="icons-holder hidden">

	</div>

	
</footer>

</div> <!-- boxed -->
</div> <!-- sb-site -->

<?php if($DP_Config->show_cookie) : ?>
	<div id="cookie-message">
		<div class="cookie-inner">
			<p>Мы используем cookie. Это позволяет нам анализировать взаимодействие посетителей с сайтом и делать его лучше. Продолжая пользоваться сайтом, вы соглашаетесь с использованием файлов cookie.</p>
			<button class="btn btn-sm cookie-btn">Принять</button>
		</div>
	</div>
<?php endif; ?>

<?php
if($DP_Content->id == 349)
{
?>
<!-- Модальное Окно для страницы vin-запроса -->
<link href="/content/general_pages/vin_zapros/hystmodal.min.css?v=<?= $DP_Config->cache_version ;?>" rel="stylesheet" type="text/css"/>
<script src="/content/general_pages/vin_zapros/hystmodal.min.js?v=<?= $DP_Config->cache_version ;?>" ></script>
<div class="hystmodal" id="vinModal" aria-hidden="true">
	<div class="hystmodal__wrap">
		<div class="hystmodal__window" role="dialog" aria-modal="true">
			<button data-hystclose class="hystmodal__close">Закрыть</button>
			<!-- Ваш HTML код модального окна -->
			<div class="body_modal">
				<div class="text">
					<h4>Где найти?</h4>
					<p>Госномер вы найдёте в Свидетельстве о регистрации (СТС) в строке «Регистрационный знак», а VIN в строке «Идентификационный номер».</p>
					<p>Также эти данные можно найти в Паспорте транспортного средства (ПТС) и полисе ОСАГО.</p>
				</div>
				<div class="img"><img src="/content/general_pages/vin_zapros/vin.png" alt=""></div>
			</div>
		</div>
	</div>
</div>
<?php
}
?>

<?php
//Подключение скрипта нижней панели
require_once($_SERVER["DOCUMENT_ROOT"]."/modules/shop/bottom_panel/bottom_panel.php");
?>

<div id="back-top">
    <a href="#header"><i class="fa fa-chevron-up"></i></a>
</div>

<script src="assets/js/styleswitcher.js"></script>
<script>SyntaxHighlighter = {all: function(){return;}};</script>

<script async src="assets/js/app.js?v=<?= $DP_Config->cache_version ;?>"></script>

<?php
if( ! $DP_Content->main_flag ){
?>

<script src="assets/js/DropdownHover.js?v=<?= $DP_Config->cache_version ;?>"></script>
<script src="assets/js/holder.js?v=<?= $DP_Config->cache_version ;?>"></script>
<script src="assets/js/commerce.js?v=<?= $DP_Config->cache_version ;?>"></script>
<script src="assets/js/e-commerce_product.js?v=<?= $DP_Config->cache_version ;?>"></script>

<?php
}
?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About &middot; Echo-Map</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23f28a6a' d='M12 2a8 8 0 0 0-8 8c0 5 8 12 8 12s8-7 8-12a8 8 0 0 0-8-8Zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/echomap-home.css') }}">
</head>
<body class="h">
@include('partials.home-nav')
<main class="w doc">
  <section id="about"><span class="eyebrow">ABOUT</span><h1>About Echo-Map</h1>
    <p>Echo-Map is a collaborative campus memory map for North Eastern Mindanao State University (NEMSU) Main Campus in Tandag. Students, alumni, and campus organizations attach photos and stories to exact places on campus, so the memories of a place stay with the place.</p>
    <p>It was built as a final system project for Web Systems and Technologies 2 by Group 3.</p></section>
  <section id="guidelines"><h2>Community Guidelines</h2>
    <ul>
      <li>Share real memories and be respectful to everyone mentioned in them.</li>
      <li>Do not post harassment, hate, explicit content, or anything that puts someone in danger.</li>
      <li>Do not share other people's private information or photos without their consent.</li>
      <li>Pick the right visibility: Private for yourself, Friends for people you follow, Public for everyone.</li>
      <li>Content that breaks these guidelines may be removed by an administrator.</li>
    </ul></section>
  <section id="privacy"><h2>Privacy Policy</h2>
    <p>Echo-Map stores the information you give it: your name, email address, a securely hashed password, and the memories, photos, locations, comments, and reactions you create.</p>
    <ul>
      <li><b>Visibility:</b> Private memories are visible only to you. Friends memories are visible to people who follow you. Public memories are visible to everyone, including visitors who are not logged in.</li>
      <li><b>AI location stories:</b> only Public memories are used to write a story. The text of those memories is sent to an AI service to generate the summary. Private and Friends memories are never sent.</li>
      <li><b>Sharing:</b> we do not sell your information.</li>
      <li><b>Your data:</b> to ask for a correction or removal, contact the project team below.</li>
    </ul>
    <p class="note">Echo-Map is a student project and is not an official NEMSU service.</p></section>
  <section id="contact"><h2>Contact</h2>
    <p>Echo-Map project team &middot; Web Systems and Technologies 2, Group 3<br>NEMSU Main Campus, Tandag City, Surigao del Sur
    @if(config('echomap.contact'))<br><a class="more" href="mailto:{{ config('echomap.contact') }}">{{ config('echomap.contact') }}</a>@endif</p></section>
</main>
@include('partials.home-footer')
</body>
</html>
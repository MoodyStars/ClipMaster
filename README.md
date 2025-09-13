```markdown
# ClipMaster (2007 remake / 2025 revival) — Static + PHP demo

This repository is a lightweight demo of a video sharing site (ClipMaster) built as an HTML5/CSS/JS front-end with simple PHP endpoints for Sign Up / Log In / Upload. It is intended as a starter project you can host locally (with PHP) or host the static parts on GitHub Pages.

Features
- Home page with featured videos and categories
- Simple PHP endpoints for user signup, login, and file upload (demo only)
- videos.json and users.json as simple storage for the demo (no DB)
- Responsive CSS and minimal JS to render videos

Important: GitHub Pages cannot execute PHP. For full functionality (upload, signup/login), run the PHP server locally. If you only want to host the static front-end, you can push the static files (HTML/CSS/JS) to GitHub Pages.

Quick start (local PHP)
1. Ensure PHP 7.4+ is installed.
2. From the project root run:
   php -S localhost:8000
3. Open http://localhost:8000 in your browser.
4. Use signup.html / login.html to create users (demo stores in users.json).
5. Use upload.html to upload video files (they will be stored in the uploads/ folder).

Security & Production notes
- This is a demo. Do NOT use this code as-is in production.
- Passwords are hashed with password_hash, but users.json is a flat file — use a proper database in production.
- Uploaded files are not virus-scanned or validated beyond basic extension checks.
- Add CSRF protections, input sanitization, rate limits, and storage quotas for real deployments.

Files included
- index.html — landing page
- css/style.css — styles
- js/app.js — client rendering logic
- signup.php — demo signup endpoint
- login.php — demo login endpoint
- upload.php — demo upload endpoint
- videos.json — sample videos list
- users.json — sample users (empty)
- .gitignore

License
- MIT
```
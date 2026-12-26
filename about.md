birthday-website/
│
├── app/
│   └── Http/
│       └── Controllers/
│           ├── BirthdayController.php
│           └── PasswordController.php
│
├── config/
│   └── birthday.php
│
├── public/
│   ├── assets/
│   │   ├── images/
│   │   │   ├── background/
│   │   │   ├── gallery/
│   │   │   └── decorations/
│   │   ├── audio/
│   │   │   └── birthday-song.mp3
│   │   └── fonts/
│   │
│   └── favicon.ico
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── birthday.blade.php
│   │   ├── components/
│   │   │   ├── music-player.blade.php
│   │   │   └── photo-gallery.blade.php
│   │   └── birthday/
│   │       ├── password-one.blade.php
│   │       ├── password-two.blade.php
│   │       └── celebration.blade.php
│   │
│   ├── css/
│   │   ├── app.css
│   │   └── birthday/
│   │       ├── password-one.css
│   │       ├── password-two.css
│   │       └── celebration.css
│   │
│   └── js/
│       ├── app.js
│       └── birthday/
│           ├── password-one.js
│           ├── password-two.js
│           ├── music-player.js
│           └── gallery.js
│
├── routes/
│   └── web.php
│
├── .env
├── .env.example
├── composer.json
├── package.json
├── vite.config.js
└── vercel.json
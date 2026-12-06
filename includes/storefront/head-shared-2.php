<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'navy': '#0B1F3A',
            'on-navy': '#FFFFFF',
            'navy-light': '#163259',
            'gold': '#C9A227',
            'gold-dark': '#7C6010',
            'on-gold': '#0B1F3A',
            'gold-soft': '#F8F1D9',
            'surface': '#F5F7FA',
            'on-surface': '#0B1F3A',
            'on-surface-variant': '#475569',
            'surface-card': '#FFFFFF',
            'outline-variant': '#E2E8F0',
            'success': '#1E9E5A',
            'on-success': '#FFFFFF',
            'rating-green': '#15803D',
            'on-rating-green': '#FFFFFF',
            'amber': '#B45309',
            'amber-soft': '#FEF3C7',
            'whatsapp': '#15803D',
            'on-whatsapp': '#FFFFFF',
            'error': '#D93025',
            'on-error': '#FFFFFF',
          },
          fontFamily: {
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Poppins"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
          transitionDuration: {
            'state-change': '150ms',
            'slide-transition': '300ms',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; }
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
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
            'on-surface': '#1A1A1A',
            'on-surface-variant': '#6B7280',
            'surface-card': '#FFFFFF',
            'outline-variant': '#E2E8F0',
            'success': '#15803D',
            'success-soft': '#DCFCE7',
            'on-success': '#FFFFFF',
            'warning': '#B45309',
            'warning-soft': '#FEF3C7',
            'error': '#D93025',
            'error-dark': '#991B1B',
            'on-error': '#FFFFFF',
            'error-soft': '#FEE2E2',
            'info': '#2563EB',
            'info-dark': '#1E40AF',
            'info-soft': '#DBEAFE',
          },
          fontFamily: {
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Poppins"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    html, body { font-family: 'Inter', sans-serif; font-size: 14px; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    #admin-sidebar.is-collapsed { width: 72px; }
    #admin-sidebar.is-collapsed .sb-text,
    #admin-sidebar.is-collapsed .sb-group-hdr { display: none; }
    #admin-sidebar.is-collapsed .sb-item { justify-content: center; padding-left: 0; padding-right: 0; }
  </style>
</head>
(function () {
  'use strict';

  var FA_TO_LUCIDE = {
    'fa-address-book': 'BookUser',
    'fa-address-card': 'IdCard',
    'fa-arrow-down': 'ArrowDown',
    'fa-arrow-left': 'ArrowLeft',
    'fa-arrow-right': 'ArrowRight',
    'fa-arrows-rotate': 'RefreshCw',
    'fa-arrows-up-down': 'ArrowUpDown',
    'fa-arrow-trend-up': 'TrendingUp',
    'fa-arrow-up': 'ArrowUp',
    'fa-arrow-up-right-from-square': 'ExternalLink',
    'fa-atom': 'Atom',
    'fa-award': 'Award',
    'fa-bars': 'Menu',
    'fa-bell': 'Bell',
    'fa-bolt': 'Zap',
    'fa-book': 'Book',
    'fa-book-bookmark': 'BookMarked',
    'fa-book-journal-whills': 'BookOpen',
    'fa-book-open': 'BookOpen',
    'fa-book-open-reader': 'BookOpenCheck',
    'fa-boxes-stacked': 'Boxes',
    'fa-box-open': 'PackageOpen',
    'fa-brain': 'Brain',
    'fa-briefcase': 'Briefcase',
    'fa-broom': 'Sparkles',
    'fa-building': 'Building',
    'fa-building-circle-check': 'Building2',
    'fa-building-columns': 'Landmark',
    'fa-building-flag': 'Landmark',
    'fa-building-user': 'Building2',
    'fa-bullhorn': 'Megaphone',
    'fa-bullseye': 'Target',
    'fa-bus': 'Bus',
    'fa-calculator': 'Calculator',
    'fa-calendar': 'Calendar',
    'fa-calendar-check': 'CalendarCheck',
    'fa-calendar-days': 'CalendarDays',
    'fa-calendar-xmark': 'CalendarX',
    'fa-camera': 'Camera',
    'fa-camera-retro': 'Camera',
    'fa-capsules': 'Pill',
    'fa-carrot': 'Carrot',
    'fa-certificate': 'BadgeCheck',
    'fa-chair': 'Armchair',
    'fa-chalkboard-user': 'Presentation',
    'fa-champagne-glasses': 'Wine',
    'fa-chart-column': 'BarChart3',
    'fa-chart-line': 'LineChart',
    'fa-chart-pie': 'PieChart',
    'fa-chart-simple': 'BarChart2',
    'fa-check': 'Check',
    'fa-check-double': 'CheckCheck',
    'fa-check-to-slot': 'Vote',
    'fa-chess': 'Crown',
    'fa-chevron-down': 'ChevronDown',
    'fa-chevron-left': 'ChevronLeft',
    'fa-chevron-right': 'ChevronRight',
    'fa-chevron-up': 'ChevronUp',
    'fa-child': 'User',
    'fa-circle-check': 'CheckCircle2',
    'fa-circle-exclamation': 'AlertCircle',
    'fa-circle-info': 'Info',
    'fa-circle-play': 'PlayCircle',
    'fa-city': 'Building2',
    'fa-clapperboard': 'Clapperboard',
    'fa-clipboard-check': 'ClipboardCheck',
    'fa-clock': 'Clock',
    'fa-cloud-rain': 'CloudRain',
    'fa-code': 'Code2',
    'fa-coins': 'Coins',
    'fa-comment-dots': 'MessageSquareMore',
    'fa-comments': 'MessagesSquare',
    'fa-compact-disc': 'Disc',
    'fa-compass': 'Compass',
    'fa-credit-card': 'CreditCard',
    'fa-crosshairs': 'Crosshair',
    'fa-crown': 'Crown',
    'fa-cube': 'Box',
    'fa-cubes': 'Boxes',
    'fa-diagram-project': 'GitFork',
    'fa-dice': 'Dices',
    'fa-display': 'Monitor',
    'fa-droplet': 'Droplet',
    'fa-drum': 'Drum',
    'fa-dumbbell': 'Dumbbell',
    'fa-earth-americas': 'Globe',
    'fa-envelope': 'Mail',
    'fa-envelope-open-text': 'MailOpen',
    'fa-eraser': 'Eraser',
    'fa-expand': 'Maximize2',
    'fa-eye': 'Eye',
    'fa-eye-slash': 'EyeOff',
    'fa-face-laugh-beam': 'Smile',
    'fa-feather-pointed': 'Feather',
    'fa-file-circle-check': 'FileCheck2',
    'fa-file-contract': 'FileSignature',
    'fa-file-lines': 'FileText',
    'fa-film': 'Film',
    'fa-filter': 'Filter',
    'fa-flag': 'Flag',
    'fa-flask': 'FlaskConical',
    'fa-flask-vial': 'FlaskConical',
    'fa-floppy-disk': 'Save',
    'fa-folder-open': 'FolderOpen',
    'fa-futbol': 'Trophy',
    'fa-gamepad': 'Gamepad2',
    'fa-gauge-high': 'Gauge',
    'fa-gears': 'Settings',
    'fa-gem': 'Gem',
    'fa-gift': 'Gift',
    'fa-globe': 'Globe',
    'fa-graduation-cap': 'GraduationCap',
    'fa-grip': 'Grip',
    'fa-guitar': 'Guitar',
    'fa-hammer': 'Hammer',
    'fa-hand-holding-dollar': 'HandCoins',
    'fa-hand-holding-heart': 'HeartHandshake',
    'fa-hand-holding-medical': 'HeartPulse',
    'fa-handshake': 'Handshake',
    'fa-handshake-angle': 'Handshake',
    'fa-hands-holding-heart': 'HeartHandshake',
    'fa-hand-sparkles': 'Sparkles',
    'fa-hashtag': 'Hash',
    'fa-headphones': 'Headphones',
    'fa-headset': 'Headset',
    'fa-heart': 'Heart',
    'fa-heart-pulse': 'HeartPulse',
    'fa-hospital': 'Hospital',
    'fa-hospital-user': 'UserCheck',
    'fa-hourglass-half': 'Hourglass',
    'fa-house': 'Home',
    'fa-house-medical': 'Hospital',
    'fa-icons': 'LayoutGrid',
    'fa-id-badge': 'Badge',
    'fa-id-card': 'IdCard',
    'fa-id-card-clip': 'IdCard',
    'fa-image': 'Image',
    'fa-images': 'Images',
    'fa-inbox': 'Inbox',
    'fa-indian-rupee-sign': 'IndianRupee',
    'fa-industry': 'Factory',
    'fa-key': 'KeyRound',
    'fa-landmark': 'Landmark',
    'fa-laptop': 'Laptop',
    'fa-laptop-code': 'Laptop',
    'fa-laptop-medical': 'Laptop',
    'fa-layer-group': 'Layers',
    'fa-leaf': 'Leaf',
    'fa-lightbulb': 'Lightbulb',
    'fa-list': 'ListChecks',
    'fa-list-check': 'ListChecks',
    'fa-list-ol': 'ListOrdered',
    'fa-location-dot': 'MapPin',
    'fa-lock': 'Lock',
    'fa-magnifying-glass': 'Search',
    'fa-map-location-dot': 'MapPinned',
    'fa-masks-theater': 'Theater',
    'fa-medal': 'Medal',
    'fa-microchip': 'Cpu',
    'fa-microphone': 'Mic',
    'fa-microphone-lines': 'Mic',
    'fa-microscope': 'Microscope',
    'fa-mobile-screen-button': 'Smartphone',
    'fa-mortar-pestle': 'FlaskRound',
    'fa-mug-hot': 'Coffee',
    'fa-music': 'Music',
    'fa-paintbrush': 'Paintbrush',
    'fa-palette': 'Palette',
    'fa-paper-plane': 'Send',
    'fa-pen': 'Pencil',
    'fa-pen-nib': 'PenTool',
    'fa-pen-ruler': 'Ruler',
    'fa-pen-to-square': 'PenLine',
    'fa-people-arrows': 'Users',
    'fa-people-carry-box': 'PackageOpen',
    'fa-people-group': 'Users',
    'fa-person-chalkboard': 'Presentation',
    'fa-person-dancing': 'Music',
    'fa-person-hiking': 'Mountain',
    'fa-person-running': 'Footprints',
    'fa-phone': 'Phone',
    'fa-phone-volume': 'PhoneCall',
    'fa-photo-film': 'Images',
    'fa-pills': 'Pill',
    'fa-play': 'Play',
    'fa-plus': 'Plus',
    'fa-print': 'Printer',
    'fa-puzzle-piece': 'Puzzle',
    'fa-quote-left': 'Quote',
    'fa-quote-right': 'Quote',
    'fa-ranking-star': 'Award',
    'fa-record-vinyl': 'Disc',
    'fa-recycle': 'Recycle',
    'fa-right-from-bracket': 'LogOut',
    'fa-right-to-bracket': 'LogIn',
    'fa-robot': 'Bot',
    'fa-rocket': 'Rocket',
    'fa-rotate-right': 'RotateCw',
    'fa-scale-balanced': 'Scale',
    'fa-seedling': 'Sprout',
    'fa-shapes': 'Shapes',
    'fa-share-nodes': 'Share2',
    'fa-shield-halved': 'ShieldCheck',
    'fa-shield-heart': 'ShieldCheck',
    'fa-signal': 'Signal',
    'fa-sliders': 'SlidersHorizontal',
    'fa-spa': 'Flower2',
    'fa-sparkles': 'Sparkles',
    'fa-spinner': 'Loader2',
    'fa-star': 'Star',
    'fa-stopwatch': 'Timer',
    'fa-store': 'Store',
    'fa-table-cells': 'Table2',
    'fa-table-tennis-paddle-ball': 'Trophy',
    'fa-tag': 'Tag',
    'fa-timeline': 'Activity',
    'fa-tower-broadcast': 'Radio',
    'fa-tractor': 'Tractor',
    'fa-trash': 'Trash2',
    'fa-trash-can': 'Trash2',
    'fa-tree': 'Trees',
    'fa-triangle-exclamation': 'AlertTriangle',
    'fa-trophy': 'Trophy',
    'fa-tv': 'Tv',
    'fa-user': 'User',
    'fa-user-check': 'UserCheck',
    'fa-user-doctor': 'Stethoscope',
    'fa-user-gear': 'UserCog',
    'fa-user-graduate': 'GraduationCap',
    'fa-user-group': 'Users',
    'fa-user-plus': 'UserPlus',
    'fa-users': 'Users',
    'fa-users-gear': 'UserCog',
    'fa-user-shield': 'ShieldCheck',
    'fa-user-slash': 'UserX',
    'fa-users-viewfinder': 'UserSearch',
    'fa-user-tie': 'BriefcaseBusiness',
    'fa-utensils': 'Utensils',
    'fa-video': 'Video',
    'fa-volleyball': 'Trophy',
    'fa-vr-cardboard': 'Glasses',
    'fa-wand-magic-sparkles': 'Wand2',
    'fa-water': 'Waves',
    'fa-wrench': 'Wrench',
    'fa-xmark': 'X'
  };

  var STYLE_TOKENS = {
    'fa-solid': true,
    'fa-regular': true,
    'fa-light': true,
    'fa-thin': true,
    'fa-duotone': true,
    'fa-brands': true,
    'fa-fw': true,
    'fa-spin': true,
    'fa-pulse': true,
    'fa-beat': true,
    'fa-fade': true,
    'fa-flip': true,
    'fa-bounce': true,
    'fa-shake': true,
    'fa-xs': true,
    'fa-sm': true,
    'fa-lg': true,
    'fa-xl': true,
    'fa-2xl': true,
    'fa-1x': true,
    'fa-2x': true,
    'fa-3x': true,
    'fa-4x': true,
    'fa-5x': true
  };

  function findFaToken(el) {
    if (!el || !el.classList) return null;
    if (el.classList.contains('fa-brands') || el.classList.contains('fab')) {
      return null;
    }
    var hasFaBase = el.classList.contains('fa-solid') ||
      el.classList.contains('fa-regular') ||
      el.classList.contains('fas') ||
      el.classList.contains('far') ||
      el.classList.contains('fa');
    if (!hasFaBase) return null;

    for (var i = 0; i < el.classList.length; i++) {
      var cls = el.classList[i];
      if (cls.indexOf('fa-') === 0 && !STYLE_TOKENS[cls] && FA_TO_LUCIDE[cls]) {
        return cls;
      }
    }
    return null;
  }

  function renderLucideIntoHost(el) {
    if (!window.lucide || !window.lucide.icons || !window.lucide.createElement) return;
    if (el.tagName !== 'I' && el.tagName !== 'SPAN') return;

    var faToken = findFaToken(el);
    if (!faToken) return;

    var lucideName = FA_TO_LUCIDE[faToken];
    var iconDef = window.lucide.icons[lucideName];
    if (!iconDef) return;

    if (el.dataset.lucideRendered === faToken && el.querySelector('svg.lucide-svg')) {
      el.classList.toggle('lucide-spin', el.classList.contains('fa-spin'));
      return;
    }

    var svg = window.lucide.createElement(iconDef);
    svg.setAttribute('class', 'lucide-svg');
    svg.setAttribute('width', '1em');
    svg.setAttribute('height', '1em');
    svg.setAttribute('aria-hidden', 'true');

    el.textContent = '';
    el.appendChild(svg);
    el.classList.add('has-lucide-svg');
    el.classList.toggle('lucide-spin', el.classList.contains('fa-spin'));
    el.dataset.lucideRendered = faToken;
  }

  function scanAndUpgrade(root) {
    if (!root || !window.lucide) return;
    if (root.nodeType === 1 && (root.tagName === 'I' || root.tagName === 'SPAN')) {
      renderLucideIntoHost(root);
    }
    if (root.querySelectorAll) {
      var nodes = root.querySelectorAll('i[class*="fa-"]');
      for (var i = 0; i < nodes.length; i++) {
        renderLucideIntoHost(nodes[i]);
      }
    }
  }

  function boot() {
    scanAndUpgrade(document.body);

    var isMutating = false;
    var observer = new MutationObserver(function (mutations) {
      if (isMutating) return;
      isMutating = true;
      try {
        for (var i = 0; i < mutations.length; i++) {
          var m = mutations[i];
          if (m.type === 'attributes' && m.target) {
            renderLucideIntoHost(m.target);
          } else if (m.addedNodes && m.addedNodes.length) {
            for (var j = 0; j < m.addedNodes.length; j++) {
              var n = m.addedNodes[j];
              if (n.nodeType === 1 && n.tagName !== 'SVG' && n.tagName !== 'PATH') {
                scanAndUpgrade(n);
              }
            }
          }
        }
      } finally {
        isMutating = false;
      }
    });

    observer.observe(document.body, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ['class']
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();

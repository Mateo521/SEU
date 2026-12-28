<?php

/**
 * Header SEU UNSL — Diseño Institucional Accesible
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"PT Sans"', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
            serif: ['"PT Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          },
          colors: {
            seu: {
              DEFAULT: '#8a0c18',
              dark: '#6b0812',
              light: '#a61120',
              soft: '#fbf2f3',
            },
            ink: '#111113',
            paper: '#f6f5f2',
          }
        }
      }
    }
  </script>
  <style type="text/tailwindcss">
    @layer base {
      html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
      body { @apply bg-white font-sans text-ink antialiased selection:bg-seu selection:text-white; }
      :focus-visible { @apply outline-2 outline-offset-2 outline-seu; }
      .dark-surface :focus-visible { @apply outline-white; }
    }
    @layer components {
      .fld { @apply block w-full rounded-sm border border-neutral-300 bg-white px-3 py-2.5 text-sm text-ink focus:border-seu focus:ring-1 focus:ring-seu; }
      .lbl { @apply mb-1.5 block text-sm font-bold text-ink; }
    }
  </style>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <?php get_template_part('template-parts/svg-sprite'); ?>

  <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-sm focus:bg-seu focus:px-4 focus:py-2.5 focus:text-sm focus:font-bold focus:text-white focus:shadow-lg">
    Saltar al contenido principal
  </a>


  <div class="dark-surface border-t-[3px] border-seu bg-ink text-neutral-200">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
      <div class="flex items-center gap-2.5">
        <span class="inline-block h-1.5 w-1.5 rounded-full bg-seu" aria-hidden="true"></span>
        <span class="font-bold tracking-wide text-white">Universidad Nacional de San Luis</span>
        <span class="hidden text-neutral-500 sm:inline" aria-hidden="true">/</span>
        <span class="hidden text-neutral-300 sm:inline">Secretaría de Extensión Universitaria</span>
      </div>
      <div class="flex items-center gap-4">
        <a href="<?php echo esc_url(home_url('/?s=')); ?>" class="inline-flex items-center gap-1 transition-colors hover:text-white">
          <span class="material-symbols-outlined text-[15px]" aria-hidden="true">search</span>
          <span>Buscador</span>
        </a>
        <span class="text-neutral-600" aria-hidden="true">|</span>
        <a href="https://www.unsl.edu.ar" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">
          UNSL
        </a>
        <span class="text-neutral-600" aria-hidden="true">|</span>
        <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="font-bold text-white transition-colors hover:text-neutral-300">
          Contacto
        </a>
      </div>
    </div>
  </div>


  <header id="main-header" class="sticky top-0 z-40 border-b border-neutral-200 bg-white/95 text-ink backdrop-blur transition-shadow duration-200">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">

      <a href="<?php echo esc_url(home_url('/')); ?>" class="flex shrink-0 items-center gap-3 focus-visible:rounded-sm" aria-label="SEU UNSL, ir al inicio">
        <img
          src="<?php echo esc_url(get_template_directory_uri() . '/logo-seu.png'); ?>"
          alt="Logo Secretaría de Extensión Universitaria - UNSL"
          class="h-12 w-auto sm:h-14">
      </a>


      <nav aria-label="Navegación principal" class="hidden lg:block">
        <ul class="flex items-center gap-1 text-[15px] font-bold text-ink">
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/institucional')); ?>">
              Institucional
            </a>
          </li>

          <li class="relative">
            <button
              type="button"
              id="formBtn"
              class="flex items-center gap-1 rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu"
              aria-expanded="false"
              aria-controls="formMenu">
              <span>Formación</span>
              <span id="formIcon" class="material-symbols-outlined text-[18px] leading-none transition-transform" aria-hidden="true">expand_more</span>
            </button>
            <ul
              id="formMenu"
              hidden
              class="absolute left-0 top-full z-30 mt-2 w-56 rounded-sm border border-neutral-200 bg-white py-1.5 shadow-xl text-sm font-normal text-ink">
              <li>
                <a class="flex items-center justify-between px-4 py-2.5 font-bold transition-colors hover:bg-seu-soft hover:text-seu" href="<?php echo esc_url(home_url('/diplomaturas')); ?>">
                  <span>Diplomaturas</span>
                  <span class="material-symbols-outlined text-[16px] text-neutral-400" aria-hidden="true">arrow_forward</span>
                </a>
              </li>
              <li>
                <a class="flex items-center justify-between px-4 py-2.5 font-bold transition-colors hover:bg-seu-soft hover:text-seu" href="<?php echo esc_url(home_url('/capacitaciones')); ?>">
                  <span>Capacitaciones</span>
                  <span class="material-symbols-outlined text-[16px] text-neutral-400" aria-hidden="true">arrow_forward</span>
                </a>
              </li>
            </ul>
          </li>

          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/becas-y-pasantias')); ?>">
              Becas y Pasantías
            </a>
          </li>
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/proyectos')); ?>">
              Proyectos
            </a>
          </li>
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/centro-cultural')); ?>">
              Reservas
            </a>
          </li>
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/agenda-eventos')); ?>">
              Agendas
            </a>
          </li>
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/noticias')); ?>">
              Noticias
            </a>
          </li>
          <li>
            <a class="rounded-sm px-3 py-2 transition-colors hover:bg-paper hover:text-seu" href="<?php echo esc_url(home_url('/premios')); ?>">
              Premios
            </a>
          </li>
        </ul>
      </nav>


      <button
        type="button"
        id="mobileMenuBtn"
        class="inline-flex items-center gap-2 rounded-sm border border-neutral-300 px-3 py-2 text-sm font-bold text-ink transition-colors hover:border-seu hover:text-seu lg:hidden"
        aria-expanded="false"
        aria-controls="mobileMenu"
        aria-label="Abrir menú de navegación">
        <span class="material-symbols-outlined text-[20px] leading-none" id="mobileMenuIcon" aria-hidden="true">menu</span>
        <span>Menú</span>
      </button>

    </div>


    <nav id="mobileMenu" hidden aria-label="Navegación móvil" class="border-t border-neutral-200 bg-white lg:hidden">
      <ul class="mx-auto max-w-7xl divide-y divide-neutral-100 px-4 py-2 text-sm font-bold text-ink sm:px-6">
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/institucional')); ?>">Institucional</a></li>
        <li class="py-3">
          <span class="block text-xs uppercase tracking-wider text-neutral-500">Formación</span>
          <div class="mt-2 flex flex-col gap-1 pl-3 border-l-2 border-seu">
            <a class="py-1.5 hover:text-seu" href="<?php echo esc_url(home_url('/diplomaturas')); ?>">Diplomaturas</a>
            <a class="py-1.5 hover:text-seu" href="<?php echo esc_url(home_url('/capacitaciones')); ?>">Capacitaciones</a>
          </div>
        </li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/becas-y-pasantias')); ?>">Becas y Pasantías</a></li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/proyectos')); ?>">Proyectos</a></li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/centro-cultural')); ?>">Reservas y Centro Cultural</a></li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/agenda-eventos')); ?>">Agendas</a></li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/noticias')); ?>">Noticias</a></li>
        <li><a class="block py-3 hover:text-seu" href="<?php echo esc_url(home_url('/premios')); ?>">Premios</a></li>
        <li><a class="block py-3 text-seu" href="<?php echo esc_url(home_url('/contacto')); ?>">Contacto</a></li>
      </ul>
    </nav>

    <?php if (function_exists('seu_breadcrumbs')) seu_breadcrumbs(); ?>
  </header>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const formBtn = document.getElementById('formBtn');
      const formMenu = document.getElementById('formMenu');
      const formIcon = document.getElementById('formIcon');

      if (formBtn && formMenu) {
        function setFormMenuOpen(open) {
          formBtn.setAttribute('aria-expanded', String(open));
          formMenu.hidden = !open;
          if (formIcon) {
            formIcon.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
          }
        }

        formBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          setFormMenuOpen(formBtn.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('click', function(event) {
          if (!formBtn.contains(event.target) && !formMenu.contains(event.target)) {
            setFormMenuOpen(false);
          }
        });

        document.addEventListener('keydown', function(event) {
          if (event.key === 'Escape' && formBtn.getAttribute('aria-expanded') === 'true') {
            setFormMenuOpen(false);
            formBtn.focus();
          }
        });
      }

      const mobileBtn = document.getElementById('mobileMenuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      const mobileIcon = document.getElementById('mobileMenuIcon');

      if (mobileBtn && mobileMenu) {
        function setMobileOpen(open) {
          mobileBtn.setAttribute('aria-expanded', String(open));
          mobileBtn.setAttribute('aria-label', open ? 'Cerrar menú de navegación' : 'Abrir menú de navegación');
          mobileMenu.hidden = !open;
          if (mobileIcon) {
            mobileIcon.textContent = open ? 'close' : 'menu';
          }
        }

        mobileBtn.addEventListener('click', function() {
          setMobileOpen(mobileBtn.getAttribute('aria-expanded') !== 'true');
        });

        document.addEventListener('keydown', function(event) {
          if (event.key === 'Escape' && mobileBtn.getAttribute('aria-expanded') === 'true') {
            setMobileOpen(false);
            mobileBtn.focus();
          }
        });
      }

      const header = document.getElementById('main-header');
      if (header) {
        window.addEventListener('scroll', function() {
          header.classList.toggle('shadow-sm', window.scrollY > 12);
        }, {
          passive: true
        });
      }
    });
  </script>
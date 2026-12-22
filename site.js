for(const form of document.forms) form.addEventListener('submit',async event=>{
  event.preventDefault();
  const button=form.querySelector('button'), status=form.querySelector('output');
  button.disabled=true;status.textContent='Enviando…';
  try {
    const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});
    const data=await response.json();status.textContent=data.mensaje;
    if(response.ok)form.reset();
  } catch {status.textContent='No pudimos confirmar el envío. Puedes escribirnos a hola@mednologyapps.com.'}
  finally {button.disabled=false}
});

const menu = document.querySelector('.site-nav');
const menuButton = document.querySelector('.menu-toggle');

if (menu && menuButton) {
  document.body.classList.add('menu-ready');
  const setMenuOpen = (open) => {
    menu.classList.toggle('is-open', open);
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
  };

  menuButton.addEventListener('click', () => setMenuOpen(!menu.classList.contains('is-open')));
  menu.addEventListener('click', (event) => {
    if (event.target.closest('a')) setMenuOpen(false);
  });
  document.addEventListener('click', (event) => {
    if (!menu.contains(event.target) && !menuButton.contains(event.target)) setMenuOpen(false);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.classList.contains('is-open')) {
      setMenuOpen(false);
      menuButton.focus();
    }
  });
  matchMedia('(min-width: 768px)').addEventListener('change', () => setMenuOpen(false));
}

const lunarMedia = document.querySelector('.lunar-media');

if (lunarMedia) {
  const canScrub = matchMedia('(min-width: 768px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
  const hero = lunarMedia.closest('.hero');
  const clips = [...lunarMedia.querySelectorAll('video')];
  let pointerPosition = 0;
  let frame = 0;
  let usedPointer = false;

  // Keep the old frame visible until the destination has finished seeking.
  function showTargetFrame() {
    frame = 0;
    if (!canScrub.matches) return;
    const targetClip = pointerPosition > 0 ? clips[1] : clips[0];
    if (targetClip.readyState < HTMLMediaElement.HAVE_CURRENT_DATA || targetClip.seeking) return;

    const finalFrame = Math.max(0, targetClip.duration - 1 / 24);
    if (!Number.isFinite(finalFrame)) return;
    const targetTime = Math.min(1, Math.abs(pointerPosition) * 1.1) * finalFrame;

    if (Math.abs(targetClip.currentTime - targetTime) > 1 / 48) {
      try { targetClip.currentTime = targetTime; } catch { /* A later media event will retry. */ }
      return;
    }

    clips.forEach((clip) => clip.classList.toggle('is-active', clip === targetClip));
    lunarMedia.classList.toggle('has-motion', !usedPointer && clips.every((clip) => clip.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA));
  }

  function queueFrame() {
    if (!frame) frame = requestAnimationFrame(showTargetFrame);
  }

  function moveAstronaut(event) {
    if (event.pointerType !== 'mouse') return;
    usedPointer = true;
    lunarMedia.classList.remove('has-motion');
    const bounds = hero.getBoundingClientRect();
    pointerPosition = 2 * ((event.clientX - bounds.left) / bounds.width) - 1;
    queueFrame();
  }

  function returnToCenter() {
    pointerPosition = 0;
    queueFrame();
  }

  for (const clip of clips) {
    clip.addEventListener('loadeddata', queueFrame);
    clip.addEventListener('seeked', queueFrame);
    clip.addEventListener('error', () => {
      clip.classList.remove('is-active');
      lunarMedia.classList.remove('has-motion');
    });
  }

  function configureMotion() {
    if (canScrub.matches) {
      for (const clip of clips) {
        if (!clip.hasAttribute('src')) {
          clip.preload = 'auto';
          clip.src = clip.dataset.src;
        }
      }
      hero.addEventListener('pointermove', moveAstronaut, { passive: true });
      hero.addEventListener('pointerleave', returnToCenter, { passive: true });
      queueFrame();
    } else {
      hero.removeEventListener('pointermove', moveAstronaut);
      hero.removeEventListener('pointerleave', returnToCenter);
      pointerPosition = 0;
      lunarMedia.classList.remove('has-motion');
      clips.forEach((clip) => clip.classList.remove('is-active'));
    }
  }

  canScrub.addEventListener('change', configureMotion);
  configureMotion();
}

const servicesMenu = document.querySelector('.services-menu');

if (servicesMenu) {
  const trigger = servicesMenu.querySelector('summary');
  const hoverMenu = matchMedia('(min-width: 768px) and (hover: hover) and (pointer: fine)');

  servicesMenu.addEventListener('pointerenter', (event) => {
    if (hoverMenu.matches && event.pointerType === 'mouse') servicesMenu.open = true;
  });

  servicesMenu.addEventListener('pointerleave', (event) => {
    const focusedLink = servicesMenu.contains(document.activeElement) && document.activeElement !== trigger;
    if (hoverMenu.matches && event.pointerType === 'mouse' && !focusedLink) servicesMenu.open = false;
  });

  servicesMenu.addEventListener('focusout', (event) => {
    if (!servicesMenu.contains(event.relatedTarget) && !servicesMenu.matches(':hover')) servicesMenu.open = false;
  });

  servicesMenu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && servicesMenu.open) {
      event.stopPropagation();
      servicesMenu.open = false;
      trigger.focus();
    }
  });

  document.addEventListener('click', (event) => {
    if (!servicesMenu.contains(event.target)) servicesMenu.open = false;
  });
  hoverMenu.addEventListener('change', () => { servicesMenu.open = false; });
}

const demo = document.querySelector('[data-service-video]');

if (demo) {
  async function prepareDemo() {
    const response = await fetch('/videos-servicios.json');
    if (!response.ok) return;
    const config = (await response.json())[demo.dataset.serviceVideo];
    if (typeof config !== 'string' || !config.trim()) return;

    const url = new URL(config, window.location.origin);
    if (url.protocol !== 'https:' && url.origin !== window.location.origin) return;
    const youtubeId = url.hostname === 'youtu.be' ? url.pathname.slice(1)
      : ['www.youtube.com', 'youtube.com', 'm.youtube.com'].includes(url.hostname) ? url.searchParams.get('v')
      : null;
    const container = demo.querySelector('.demo-media');
    const serviceTitle = document.querySelector('#service-title').textContent;

    if (youtubeId && /^[a-zA-Z0-9_-]{11}$/.test(youtubeId)) {
      const play = document.createElement('button');
      play.type = 'button';
      play.textContent = 'Reproducir demo';
      play.addEventListener('click', () => {
        const player = document.createElement('iframe');
        player.src = `https://www.youtube-nocookie.com/embed/${youtubeId}?autoplay=1`;
        player.title = `Demo de ${serviceTitle}`;
        player.allow = 'autoplay; fullscreen';
        player.allowFullscreen = true;
        container.replaceChildren(player);
        player.focus();
      }, { once: true });
      container.replaceChildren(play);
    } else if (/\.mp4$/i.test(url.pathname)) {
      const player = document.createElement('video');
      player.src = url.href;
      player.controls = true;
      player.preload = 'none';
      player.playsInline = true;
      player.setAttribute('aria-label', `Demo de ${serviceTitle}`);
      const placeholder = container.firstElementChild;
      player.addEventListener('error', () => {
        placeholder.textContent = 'No pudimos reproducir el video.';
        container.replaceChildren(placeholder);
      }, { once: true });
      container.replaceChildren(player);
    }
  }

  prepareDemo().catch(() => { /* Keep the placeholder available if the video cannot be loaded. */ });
}

// Use the shared PHP website layout when it is available. Standalone HTML still works.
(function () {
  const embedded = new URLSearchParams(location.search).has('embed');
  if (embedded) {
    document.body.classList.add('embed-view');
    let lastHeight = 0;
    new ResizeObserver(() => {
      const height = Math.ceil(document.body.getBoundingClientRect().height);
      if (height !== lastHeight) { lastHeight = height; parent.postMessage({type:'poker-tools-height',height},location.origin); }
    }).observe(document.body);
    return;
  }
  if (location.protocol !== 'http:' && location.protocol !== 'https:') return;
  fetch('../calculator-host.php').then(response => response.ok ? response.json() : null).then(config => {
    if (config?.pokerWebsiteShell !== 1) return;
    const file = location.pathname.split('/').pop();
    const tool = file === 'icm.html' ? 'icm' : file === 'icm-spot.html' ? 'final-table' : 'hand';
    const destination = new URL('../calculator.php', location.href);
    if (tool !== 'hand') destination.searchParams.set('tool',tool);
    destination.hash = location.hash;
    location.replace(destination.href);
  }).catch(() => {});
})();

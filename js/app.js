// Minimal client scripts to load videos.json and render featured videos.
// This script also manages a tiny "session" in localStorage for the static demo.

const VIDEOS_JSON = 'videos.json';
const videosGrid = document.getElementById('videos-grid');

async function loadVideos() {
  try {
    const res = await fetch(VIDEOS_JSON);
    if (!res.ok) throw new Error('Could not fetch videos.json');
    const data = await res.json();
    renderVideos(data);
  } catch (err) {
    videosGrid.innerHTML = '<div class="card">No videos available (or running from file://). To enable uploads and dynamic content, host this project with PHP on a server or run php -S localhost:8000</div>';
    console.warn(err);
  }
}

function renderVideos(list) {
  if (!Array.isArray(list) || list.length === 0) {
    videosGrid.innerHTML = '<div class="card">No featured videos yet.</div>';
    return;
  }
  videosGrid.innerHTML = '';
  list.slice(0,8).forEach(v => {
    const el = document.createElement('div');
    el.className = 'card';
    el.innerHTML = `
      <video controls poster="${v.poster || ''}">
        <source src="${v.file}" type="${v.type || 'video/mp4'}">
        Your browser does not support the video tag.
      </video>
      <h4>${escapeHtml(v.title || 'Untitled')}</h4>
      <p class="muted">${escapeHtml(v.uploader || 'Unknown')} • ${escapeHtml(v.category || '')}</p>
    `;
    videosGrid.appendChild(el);
  });
}

function escapeHtml(s){
  return String(s || '').replace(/[&<>"']/g, c=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[c]));
}

document.addEventListener('DOMContentLoaded', () => {
  loadVideos();
});
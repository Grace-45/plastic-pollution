<?php
$pageTitle = 'Latest on Plastic | News';
$current_page = 'news';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <header class="hero">
    <h1>Latest on Plastic</h1>
    <p>Current updates, news, and developments from the Pentecost University Environmental Action Group.</p>
  </header>

  <div id="loading" style="text-align:center; padding:3rem; font-weight:600; color:var(--slate-400);">Fetching latest updates...</div>
  <div class="blog-grid" id="blogGrid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap:2.5rem; margin:3rem 0; display:none;"></div>
</main>

<script>
  async function loadBlog() {
    const grid = document.getElementById('blogGrid');
    const loader = document.getElementById('loading');
    try {
      const data = await api('blog_list', {}, 'GET');
      if (data.posts && data.posts.length) {
        grid.innerHTML = data.posts.map(post => `
          <article class="card" style="padding:0; overflow:hidden; display:flex; flex-direction:column;">
            <div style="height:200px; background:url('${post.image_url || 'images/nature.png'}') center/cover;"></div>
            <div style="padding:1.5rem; flex-grow:1; display:flex; flex-direction:column;">
              <div style="font-size:0.75rem; color:var(--slate-500); font-weight:700; text-transform:uppercase; margin-bottom:0.5rem;">${new Date(post.created_at).toLocaleDateString()} • By ${post.author}</div>
              <h2 style="font-size:1.25rem; margin:0 0 1rem;">${post.title}</h2>
              <p class="muted" style="margin-bottom:1.5rem;">${post.content.length > 100 ? post.content.substring(0, 100) + '...' : post.content}</p>
              <a href="post.php?id=${post.id}" style="margin-top:auto; color:var(--primary); font-weight:700; text-decoration:none;">Read More &rarr;</a>
            </div>
          </article>
        `).join('');
        loader.style.display = 'none';
        grid.style.display = 'grid';
      } else {
        loader.textContent = 'No news updates yet.';
      }
    } catch (e) { loader.textContent = 'Failed to load news.'; }
  }
  window.addEventListener('DOMContentLoaded', loadBlog);
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>

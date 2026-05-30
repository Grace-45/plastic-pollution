<?php
$pageTitle = 'Blog Post | PlasticPollutions';
$current_page = 'news';
include __DIR__ . '/includes/templates/header.php';
?>

<main class="wrap">
  <div id="loading" style="text-align:center; padding:5rem; font-weight:600; color:var(--slate-400);">Loading article...</div>
  <div id="errorBox" class="notice" style="display:none; margin-top:2rem;"></div>

  <article id="postContent" style="display:none; max-width:800px; margin:0 auto; padding-top:2rem;">
    <div style="margin-bottom: 2rem;">
      <a href="latest.php" style="color:var(--primary); text-decoration:none; font-weight:600;">&larr; Back to News</a>
    </div>
    
    <header style="margin-bottom: 2rem;">
      <div id="postMeta" style="font-size:0.9rem; color:var(--slate-500); font-weight:700; text-transform:uppercase; margin-bottom:1rem;"></div>
      <h1 id="postTitle" style="font-size:3rem; line-height:1.2; margin-bottom:1.5rem;"></h1>
    </header>
    
    <div id="postImage" style="width:100%; height:400px; background-color:var(--slate-200); background-position:center; background-size:cover; border-radius:16px; margin-bottom:3rem;"></div>
    
    <div id="postBody" style="font-size:1.1rem; line-height:1.8; color:var(--slate-700);"></div>
  </article>
</main>

<script>
  async function loadPost() {
    const urlParams = new URLSearchParams(window.location.search);
    const postId = urlParams.get('id');
    
    if (!postId) {
      document.getElementById('loading').style.display = 'none';
      const errorBox = document.getElementById('errorBox');
      errorBox.style.display = 'block';
      msg(errorBox, 'No post ID provided.', false);
      return;
    }

    try {
      const data = await api('blog_get', { id: postId }, 'GET');
      if (data.ok && data.post) {
        document.getElementById('loading').style.display = 'none';
        
        document.getElementById('postTitle').textContent = data.post.title;
        document.getElementById('postMeta').textContent = `${new Date(data.post.created_at).toLocaleDateString()} • By ${data.post.author}`;
        
        const img = document.getElementById('postImage');
        if (data.post.image_url) {
          img.style.backgroundImage = `url('${data.post.image_url}')`;
        } else {
          img.style.backgroundImage = `url('images/nature.png')`;
        }
        
        // Basic line-break to paragraph conversion
        const contentHtml = data.post.content.split('\n').filter(p => p.trim() !== '').map(p => `<p style="margin-bottom:1.5rem;">${p}</p>`).join('');
        document.getElementById('postBody').innerHTML = contentHtml;
        
        document.getElementById('postContent').style.display = 'block';
        document.title = data.post.title + ' | PlasticPollutions';
      }
    } catch (e) {
      document.getElementById('loading').style.display = 'none';
      const errorBox = document.getElementById('errorBox');
      errorBox.style.display = 'block';
      msg(errorBox, e.message || 'Failed to load the article.', false);
    }
  }

  window.addEventListener('DOMContentLoaded', loadPost);
</script>

<?php include __DIR__ . '/includes/templates/footer.php'; ?>

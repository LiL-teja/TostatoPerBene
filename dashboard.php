<?php
session_start();
if (!isset($_SESSION['nickname'])) {
    header("Location: login.php");
    exit();
}
include('db_config.php');?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard | Tostato Per Bene</title>
    <style>
        /* --- RICERCA LIVE --- */
        .search-container {
            position: relative;
        }
        #search-results-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            right: 0;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.10);
            z-index: 2000;
            overflow: hidden;
            min-width: 320px;
        }
        .search-result-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            text-decoration: none;
            color: var(--primary);
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        .search-result-item:last-child {
            border-bottom: none;
        }
        .search-result-item:hover {
            background: #f9f9f9;
        }
        .search-result-img {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
            background: var(--border);
        }
        .search-result-info {
            flex: 1;
            min-width: 0;
        }
        .search-result-title {
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .search-result-tag {
            font-size: 11px;
            color: var(--accent);
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .search-no-results {
            padding: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
            font-style: italic;
        }
        .search-loading {
            padding: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<header>
    <?php 
        $home_link = isset($_SESSION['id_utente']) ? 'dashboard.php' : 'index.php'; 
    ?>
    <a href="<?php echo $home_link; ?>" class="logo" style="text-decoration: none; color: inherit;">
        Tostato <span>Per Bene</span>
    </a>
    
    <div class="search-container">
        <svg class="icon-svg" viewBox="0 0 24 24" style="width:18px">
            <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke="currentColor" fill="none" stroke-width="2"></path>
        </svg>
        <input type="text" id="search-input" placeholder="Cerca post..." autocomplete="off">
        <div id="search-results-dropdown"></div>
    </div>

    <div class="nav-icons">
        <?php if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] == 'admin'): ?>
            <a href="moderatore.php" style="color: inherit; display: flex; align-items: center; margin-right: 10px;">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 24px; height: 24px;">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
            </a>
        <?php endif; ?>

        <div class="menu-wrapper">
            <svg id="menuTrigger" class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="cursor: pointer;">
                <path d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>

            <div id="mainDropdown" class="dropdown-menu">
                <a href="ai_info.php" class="dropdown-item">Disclaimer AI</a>
                <a href="privacy.php" class="dropdown-item">Privacy Policy</a>
                <?php if(isset($_SESSION['id_utente'])): ?>
                    <hr style="border: 0; border-top: 1px solid #eee; margin: 5px 0;">
                    <a href="logout.php" class="dropdown-item" style="color: #dc3545;">Logout</a>
                <?php endif; ?>
            </div>
        </div>

        <?php 
            $target_link = isset($_SESSION['id_utente']) ? 'profilo.php' : 'login.php';
        ?>
        <a href="<?php echo $target_link; ?>" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
            <div class="user-profile" style="cursor: pointer; display: flex; align-items: center;">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"></path>
                </svg>
                <?php if(isset($_SESSION['nickname'])): ?>
                    <span style="margin-left: 8px; font-size: 0.9em; font-weight: 500;">
                        <?php echo htmlspecialchars($_SESSION['nickname']); ?>
                    </span>
                <?php endif; ?>
            </div>
        </a>
    </div>
</header>

<main>
    <h1>Gli ultimi tentativi</h1>
    <p style="color: var(--text-muted); margin-top: -30px; margin-bottom: 40px;">Bentornato, <?php echo $_SESSION['nickname']; ?>!</p>

    <div class="posts-grid" id="posts-container">
    <?php
    $totale_query = mysqli_query($conn, "SELECT COUNT(*) as totale FROM post");
    $totale_row = mysqli_fetch_assoc($totale_query);
    $totale_post = $totale_row['totale'];

    $limit_iniziale = (isset($_SESSION['ruolo']) && $_SESSION['ruolo'] == 'admin') ? 2 : 3; 

    if(isset($_SESSION['ruolo']) && $_SESSION['ruolo'] == 'admin'): ?>
        <article class="post-card" style="background: #f1f3f5; border: 2px dashed #adb5bd; min-height: 350px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <a href="nuovoPost.php" style="text-decoration: none; color: #495057; display: flex; flex-direction: column; align-items: center; text-align: center; width: 100%; height: 100%; justify-content: center;">
                <div style="background: white; border-radius: 50%; width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 20px;">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#212529" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                </div>
                <h2 style="font-size: 1.5rem; margin: 0; font-family: sans-serif; font-weight: bold;">Aggiungi post</h2>
            </a>
        </article>
    <?php endif; ?>

    <?php
    $sql = "SELECT * FROM post ORDER BY dataPubb DESC LIMIT $limit_iniziale";
    $result = mysqli_query($conn, $sql);

    if ($result->num_rows > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            ?>
            <article class="post-card">
                <div class="post-img">
                    <img src="img/upload/post/<?php echo htmlspecialchars($row['img']); ?>" alt="<?php echo htmlspecialchars($row['titolo']); ?>">
                </div>
                <div class="post-content">
                    <span class="post-tag"><?php echo htmlspecialchars($row['tag']); ?></span>
                    <h2 class="post-title">
                        <a href="post.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:inherit;">
                            <?php echo htmlspecialchars($row['titolo']); ?>
                        </a>
                    </h2>
                    <div class="post-footer">
                        <a href="post.php?id=<?php echo $row['id']; ?>#commenta" class="footer-action" style="text-decoration:none; color:inherit;">Commenta</a>
                    </div>
                </div>
            </article>
            <?php
        }
    }
    ?>
</div>

<?php if ($totale_post > $limit_iniziale): ?>
    <button id="loadMoreBtn" class="btn-load">Mostra altri post</button>
    <p id="noMorePostsMsg" style="display:none; text-align:center; color:#888; margin-top:20px; font-style:italic;">Nuovi post prossimamente</p>
<?php else: ?>
    <p style="text-align:center; color:#888; margin-top:20px; font-style:italic;">Nuovi post prossimamente</p>
<?php endif; ?>               

</main>

<script>
    // --- RICERCA LIVE ---
    const searchInput = document.getElementById('search-input');
    const dropdown = document.getElementById('search-results-dropdown');
    let searchTimer = null;

    searchInput.addEventListener('input', function() {
        const q = this.value.trim();
        clearTimeout(searchTimer);

        if (q.length < 2) {
            dropdown.style.display = 'none';
            return;
        }

        dropdown.style.display = 'block';
        dropdown.innerHTML = '<div class="search-loading">Ricerca in corso...</div>';

        searchTimer = setTimeout(() => {
            fetch('search_posts.php?q=' + encodeURIComponent(q))
                .then(res => res.json())
                .then(posts => {
                    if (posts.length === 0) {
                        dropdown.innerHTML = '<div class="search-no-results">Nessun post trovato per "' + escapeHtml(q) + '"</div>';
                        return;
                    }

                    dropdown.innerHTML = posts.map(post => `
                        <a href="post.php?id=${post.id}" class="search-result-item">
                            <img class="search-result-img" src="img/upload/post/${escapeHtml(post.img)}" alt="${escapeHtml(post.titolo)}">
                            <div class="search-result-info">
                                <div class="search-result-title">${escapeHtml(post.titolo)}</div>
                                <div class="search-result-tag">${escapeHtml(post.tag)}</div>
                            </div>
                        </a>
                    `).join('');
                })
                .catch(() => {
                    dropdown.innerHTML = '<div class="search-no-results">Errore nella ricerca. Riprova.</div>';
                });
        }, 300); // debounce 300ms
    });

    // Chiude il dropdown cliccando fuori
    document.addEventListener('click', function(e) {
        if (!searchInput.closest('.search-container').contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    // Riapre se si rifocalizza l'input con testo
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2 && dropdown.innerHTML !== '') {
            dropdown.style.display = 'block';
        }
    });

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // --- GESTIONE "CARICA ALTRO" ---
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const postsContainer = document.getElementById('posts-container');
    const noMoreMsg = document.getElementById('noMorePostsMsg');
    
    let offset = <?php echo $limit_iniziale; ?>;
    const limit = 12;
    const totalPosts = <?php echo $totale_post; ?>;

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            loadMoreBtn.innerText = "Caricamento...";
            loadMoreBtn.disabled = true;

            let formData = new FormData();
            formData.append('offset', offset);
            formData.append('limit', limit);

            fetch('load_posts.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                postsContainer.insertAdjacentHTML('beforeend', data);
                offset += limit;

                if (offset >= totalPosts) {
                    loadMoreBtn.style.display = 'none';
                    noMoreMsg.style.display = 'block';
                } else {
                    loadMoreBtn.innerText = "Mostra altri post";
                    loadMoreBtn.disabled = false;
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }

    // --- GESTIONE MENU A TENDINA ---
    const menuTrigger = document.getElementById('menuTrigger');
    const mainDropdown = document.getElementById('mainDropdown');

    if(menuTrigger){
        menuTrigger.onclick = (e) => {
            e.stopPropagation();
            mainDropdown.classList.toggle('show');
        };

        window.addEventListener('click', (e) => {
            if (!mainDropdown.contains(e.target) && e.target !== menuTrigger) {
                mainDropdown.classList.remove('show');
            }
        });
    }
</script>

</body>
</html>
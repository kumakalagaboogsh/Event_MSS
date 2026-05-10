<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Evaluations | NU Lipa EMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --blue-900: #183d7e;
      --gold: #f5c36c;
      --ink: #12356b;
      --bg: #f2f3f8;
      --line: #23457e;
      --text: #1a3462;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
    }

    .layout {
      min-height: 100vh;
      display: grid;
      grid-template-columns: 210px 1fr;
    }

    .sidebar {
      border-right: 1px solid #e3e5ef;
      background: #f6f7fb;
      padding: 22px 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .brand {
      font-weight: 800;
      color: var(--ink);
      font-size: 28px;
      line-height: 1;
      letter-spacing: .4px;
    }

    .brand small {
      margin-top: 6px;
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      background: #112f67;
      color: #fff;
      border-radius: 4px;
      padding: 4px 8px;
      line-height: 1;
    }

    .menu-title {
      margin: 28px 4px 10px;
      color: #9ca6be;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .8px;
    }

    .menu {
      display: grid;
      gap: 8px;
    }

    .menu a {
      text-decoration: none;
      color: #354f80;
      font-size: 16px;
      font-weight: 700;
      border-radius: 14px;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      border: 2px solid transparent;
    }

    .menu a svg {
      width: 16px;
      height: 16px;
      stroke: currentColor;
      fill: none;
      stroke-width: 2;
    }

    .menu a.active {
      background: var(--gold);
      border-color: var(--line);
      color: #16386d;
      box-shadow: 3px 3px 0 0 #233f74;
    }

    .logout {
      margin-top: 16px;
      text-decoration: none;
      color: #ea3640;
      border: 2px solid #f0b2b5;
      border-radius: 13px;
      font-size: 14px;
      font-weight: 700;
      padding: 10px 14px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .content {
      padding: 24px 24px 20px;
    }

    .page-title {
      margin: 0;
      color: var(--ink);
      font-size: 42px;
      line-height: 1.04;
      font-weight: 800;
    }

    .page-subtitle {
      margin: 8px 0 18px;
      color: #677a9a;
      font-size: 15px;
      font-weight: 500;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      align-items: start;
    }

    .review-card {
      background: #fff;
      border: 2px solid #e2e6ee;
      border-radius: 14px;
      padding: 18px 20px;
      min-height: 188px;
      box-shadow: 0 1px 4px rgba(15, 39, 80, .05);
    }

    .review-card.focus {
      border-color: #224381;
      box-shadow: 7px 7px 0 0 #1f3f79;
    }

    .card-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px;
    }

    .identity {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 1.5px solid #4e6ba0;
      background: #f0dcbc;
      display: grid;
      place-items: center;
      font-size: 16px;
      color: #15396f;
      font-weight: 700;
    }

    .name {
      margin: 0;
      font-size: 32px;
      color: #163a70;
      font-weight: 800;
      line-height: 1.1;
    }

    .name.warn {
      color: #f0b85f;
    }

    .date {
      margin-top: 2px;
      color: #7d8faa;
      font-size: 12px;
      font-weight: 500;
    }

    .score {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      border: 1.5px solid #3d5f94;
      color: #17396f;
      background: #f6c46d;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 700;
      padding: 3px 8px;
      line-height: 1;
    }

    .score svg {
      width: 12px;
      height: 12px;
      fill: #17396f;
      stroke: #17396f;
      stroke-width: 1;
    }

    .event-name {
      margin: 0;
      color: #4f6f97;
      font-size: 11px;
      letter-spacing: .9px;
      font-weight: 800;
      text-transform: uppercase;
    }

    .quote {
      margin: 4px 0 12px;
      font-size: 12px;
      font-style: italic;
      color: #5c7397;
      line-height: 1.5;
    }

    .card-foot {
      border-top: 1px solid #eaedf3;
      padding-top: 10px;
      text-align: right;
    }

    .read-link {
      appearance: none;
      background: transparent;
      border: 0;
      padding: 0;
      cursor: pointer;
      color: #17396f;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: .7px;
      text-transform: uppercase;
      text-decoration: underline;
    }

    .review-modal {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 14px;
      background: rgba(11, 24, 48, .56);
      backdrop-filter: blur(5px);
      z-index: 1000;
    }

    .review-modal.open {
      display: flex;
      animation: fadeIn .18s ease-out;
    }

    .review-modal-card {
      width: min(860px, 100%);
      max-height: min(88vh, 980px);
      overflow: hidden;
      border-radius: 16px;
      background: #fff;
      border: 2px solid #e2e6ee;
      box-shadow: 0 24px 80px rgba(9, 22, 46, .28);
      display: grid;
      grid-template-rows: auto 1fr;
      transform: translateY(10px) scale(.985);
      opacity: 0;
      transition: transform .2s ease, opacity .2s ease;
    }

    .review-modal.open .review-modal-card {
      transform: translateY(0) scale(1);
      opacity: 1;
    }

    .review-modal-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      padding: 16px 18px;
      background: linear-gradient(135deg, #1f4a89, #18386d);
      color: #fff;
    }

    .review-modal-kicker {
      margin: 0 0 4px;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      opacity: .82;
    }

    .review-modal-title {
      margin: 0;
      font-size: 22px;
      line-height: 1.2;
      font-weight: 800;
    }

    .review-modal-close {
      appearance: none;
      border: 0;
      background: rgba(255, 255, 255, .14);
      color: #fff;
      width: 40px;
      height: 40px;
      border-radius: 12px;
      font-size: 24px;
      line-height: 1;
      cursor: pointer;
      flex: 0 0 auto;
    }

    .review-modal-body {
      overflow: auto;
      padding: 16px;
      background: #f7f9fc;
    }

    .review-modal-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 220px;
      gap: 12px;
      align-items: start;
    }

    .review-modal-panel,
    .review-modal-rating {
      background: #fff;
      border: 2px solid #e4e8f1;
      border-radius: 16px;
      box-shadow: 0 1px 4px rgba(15, 39, 80, .05);
    }

    .review-modal-panel {
      padding: 14px;
    }

    .review-summary {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 12px;
    }

    .review-summary-chip {
      border: 1px solid #e5e9f1;
      border-radius: 999px;
      background: #f8fbff;
      color: #16386d;
      font-size: 11px;
      font-weight: 700;
      padding: 7px 10px;
      line-height: 1;
    }

    .review-modal-rating {
      padding: 14px;
      background: linear-gradient(180deg, #f7c95f, #f2b94d);
      border-color: #b9841c;
      box-shadow: 4px 4px 0 0 #23457e;
    }

    .review-modal-rating .rating-value {
      margin: 0;
      font-size: 34px;
      line-height: 1;
      font-weight: 800;
      color: #17396f;
    }

    .rating-stars {
      display: inline-flex;
      gap: 4px;
      margin-top: 10px;
      font-size: 18px;
      line-height: 1;
      color: rgba(23, 57, 111, .28);
    }

    .rating-star.filled {
      color: #17396f;
    }

    .review-modal-loading,
    .review-modal-empty {
      padding: 28px 16px;
      text-align: center;
      color: #17396f;
      font-weight: 700;
    }

    .review-meta-grid {
      display: grid;
      gap: 10px;
    }

    .review-meta-item {
      border: 1px solid #e5e9f1;
      border-radius: 14px;
      padding: 10px 12px;
      background: #fafcff;
    }

    .review-meta-label {
      margin: 0 0 4px;
      color: #6e7f9c;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: .8px;
      text-transform: uppercase;
    }

    .review-meta-value {
      margin: 0;
      color: #16386d;
      font-size: 14px;
      font-weight: 700;
      line-height: 1.5;
      word-break: break-word;
    }

    .review-comment {
      margin-top: 12px;
      border-top: 1px solid #edf0f6;
      padding-top: 12px;
    }

    .review-comment-text {
      margin: 0;
      white-space: pre-wrap;
      color: #4c6387;
      line-height: 1.7;
      font-size: 14px;
    }

    .review-additional {
      margin-top: 12px;
      border-top: 1px solid #edf0f6;
      padding-top: 12px;
    }

    .review-additional-list {
      margin: 0;
      padding-left: 18px;
      color: #4c6387;
      line-height: 1.7;
      font-size: 14px;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @media (max-width: 1300px) {
      .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 920px) {
      .review-modal {
        padding: 10px;
      }

      .review-modal-card {
        width: min(100%, 860px);
        max-height: 92vh;
      }

      .review-modal-grid {
        grid-template-columns: 1fr;
      }

      .review-modal-rating {
        box-shadow: 0 1px 4px rgba(15, 39, 80, .05);
      }

      .review-modal-title {
        font-size: 20px;
      }
    }

    @media (max-width: 1060px) {
      .layout {
        grid-template-columns: 1fr;
      }

      .sidebar {
        flex-direction: row;
        align-items: center;
        gap: 14px;
        border-right: 0;
        border-bottom: 1px solid #e3e5ef;
        padding: 14px;
      }

      .sidebar .top,
      .sidebar .bottom {
        display: contents;
      }

      .menu-title,
      .logout {
        display: none;
      }

      .menu {
        display: flex;
        flex-wrap: wrap;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .page-title {
        font-size: 28px;
      }

      .page-subtitle {
        font-size: 14px;
      }
    }
  </style>
</head>

<body>
  <div class="layout">
    <aside class="sidebar">
      <div class="top">
        <div class="brand">NU Lipa EMS<br><small>Admin</small></div>
        <p class="menu-title">ADMIN MENU</p>

        <nav class="menu" aria-label="Admin menu">
          <a href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24">
              <rect x="4" y="4" width="6" height="6" rx="1"></rect>
              <rect x="14" y="4" width="6" height="6" rx="1"></rect>
              <rect x="4" y="14" width="6" height="6" rx="1"></rect>
              <rect x="14" y="14" width="6" height="6" rx="1"></rect>
            </svg>
            Dashboard
          </a>
          <a href="{{ route('admin.events') }}">
            <svg viewBox="0 0 24 24">
              <rect x="3" y="5" width="18" height="16" rx="2"></rect>
              <line x1="8" y1="3" x2="8" y2="7"></line>
              <line x1="16" y1="3" x2="16" y2="7"></line>
            </svg>
            Events
          </a>
          <a href="{{ route('admin.participants') }}">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="8" r="4"></circle>
              <path d="M4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5"></path>
            </svg>
            Participants
          </a>
          <a href="{{ route('admin.evaluations') }}" class="active">
            <svg viewBox="0 0 24 24">
              <path d="M4 4h16v12H7l-3 4z"></path>
            </svg>
            Evaluations
          </a>
        </nav>
      </div>

      <div class="bottom">
        <form action="{{ route('logout') }}" method="post">
          @csrf
          <button type="submit" class="logout" style="background: transparent; font-family: inherit; cursor: pointer;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
              <polyline points="16 17 21 12 16 7"></polyline>
              <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            LOGOUT
          </button>
        </form>
      </div>
    </aside>

    <main class="content">
      <h1 class="page-title">Event Evaluations</h1>
      <p class="page-subtitle">Review feedback and comments from event participants.</p>

      <section class="cards" aria-label="Evaluation cards">
        @forelse ($evaluations as $evaluation)
          <article class="review-card {{ $loop->first ? 'focus' : '' }}">
            <div class="card-head">
              <div class="identity">
                <span class="avatar">{{ $evaluation['avatar'] }}</span>
                <div>
                  <p class="name">{{ $evaluation['reviewer_name'] }}</p>
                  <p class="date">{{ $evaluation['date'] }}</p>
                </div>
              </div>
              <span class="score">
                <svg viewBox="0 0 24 24">
                  <path d="M12 2.5l2.8 5.6 6.2.9-4.5 4.4 1.1 6.1L12 16.8 6.4 19.5l1.1-6.1L3 9l6.2-.9L12 2.5z"></path>
                </svg>
                {{ $evaluation['score'] }}
              </span>
            </div>

            <p class="event-name">{{ $evaluation['event_name'] }}</p>
            <p class="quote">"{{ $evaluation['comment_preview'] }}"</p>

            <div class="card-foot">
              <button
                type="button"
                class="read-link"
                data-evaluation-id="{{ $evaluation['id'] }}"
                data-evaluation-url="{{ route('admin.evaluations.show', ['evaluationId' => $evaluation['id']]) }}"
                title="Open the full review for {{ $evaluation['reviewer_name'] }}">
                Read Full Review →
              </button>
            </div>
          </article>
        @empty
          <article class="review-card" style="grid-column: 1 / -1; min-height: 140px; display: grid; place-items: center; text-align: center;">
            <div>
              <p class="name" style="font-size: 24px; margin-bottom: 8px;">No Evaluations Yet</p>
              <p class="quote" style="margin: 0; font-size: 14px;">Submitted participant evaluations will appear here.</p>
            </div>
          </article>
        @endforelse
      </section>
    </main>
  </div>

  <div class="review-modal" id="reviewModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle">
    <div class="review-modal-card">
      <div class="review-modal-head">
        <div>
          <p class="review-modal-kicker" id="reviewModalKicker">Full Review</p>
          <h2 class="review-modal-title" id="reviewModalTitle">Loading review...</h2>
        </div>
        <button type="button" class="review-modal-close" id="reviewModalClose" aria-label="Close review">×</button>
      </div>
      <div class="review-modal-body" id="reviewModalBody">
        <div class="review-modal-loading">Select a review to view the full details.</div>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const modal = document.getElementById('reviewModal');
      const modalBody = document.getElementById('reviewModalBody');
      const modalTitle = document.getElementById('reviewModalTitle');
      const modalKicker = document.getElementById('reviewModalKicker');
      const closeButton = document.getElementById('reviewModalClose');

      if (!modal || !modalBody || !modalTitle || !closeButton) {
        return;
      }

      const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');

      const renderLoading = (message) => {
        modalTitle.textContent = 'Loading review...';
        modalBody.innerHTML = `<div class="review-modal-loading">${escapeHtml(message)}</div>`;
      };

      const renderError = (message) => {
        modalTitle.textContent = 'Review not found';
        modalBody.innerHTML = `<div class="review-modal-empty">${escapeHtml(message)}</div>`;
      };

      const renderReview = (evaluation) => {
        const additionalAnswers = Array.isArray(evaluation.additional_answers) ? evaluation.additional_answers : [];
        const hasAdditionalAnswers = additionalAnswers.length > 0;
        const scoreValue = Number(evaluation.score_raw ?? evaluation.score ?? 0);
        const filledStars = Math.max(0, Math.min(5, Math.round(scoreValue)));
        const ratingStars = Array.from({ length: 5 }, (_, index) => `<span class="rating-star ${index < filledStars ? 'filled' : ''}">★</span>`).join('');
        modalKicker.textContent = `Evaluation #${evaluation.id}`;
        modalTitle.textContent = evaluation.participant_name || 'Full Review';
        modalBody.innerHTML = `
          <div class="review-modal-grid">
            <div class="review-modal-panel">
              <div class="review-summary">
                <span class="review-summary-chip">Event: ${escapeHtml(evaluation.event_name || 'Unknown Event')}</span>
                <span class="review-summary-chip">Date: ${escapeHtml(evaluation.evaluated_at || 'Not available')}</span>
                <span class="review-summary-chip">Role: ${escapeHtml(evaluation.participant_role ? evaluation.participant_role.replace(/\b\w/g, (m) => m.toUpperCase()) : 'Not specified')}</span>
                <span class="review-summary-chip">Reviewer: ${escapeHtml(evaluation.reviewer_name || 'Unknown Reviewer')}</span>
              </div>

              <div class="review-meta-grid">
                <div class="review-meta-item">
                  <p class="review-meta-label">Participant Email</p>
                  <p class="review-meta-value">${escapeHtml(evaluation.participant_email || 'Email not available')}</p>
                </div>
                <div class="review-meta-item">
                  <p class="review-meta-label">Paper</p>
                  <p class="review-meta-value">${escapeHtml(evaluation.paper_title || 'No paper title available')}</p>
                  <p class="review-meta-value" style="color:#6e7f9c; font-weight:600;">${escapeHtml(evaluation.paper_status ? evaluation.paper_status.replace(/\b\w/g, (m) => m.toUpperCase()) : 'Status not available')}</p>
                </div>
              </div>

              <div class="review-comment">
                <p class="review-meta-label">Participant Comment / Feedback</p>
                <p class="review-comment-text">${escapeHtml(evaluation.comment || 'No comment provided.')}</p>
              </div>

              ${hasAdditionalAnswers ? `
              <div class="review-additional">
                <p class="review-meta-label">Other Evaluation Answers</p>
                <ul class="review-additional-list">${additionalAnswers.map((answer) => `<li>${escapeHtml(answer)}</li>`).join('')}</ul>
              </div>
              ` : ''}
            </div>

            <aside class="review-modal-rating">
              <p class="review-meta-label" style="color: rgba(23, 57, 111, .82);">Rating Score</p>
              <p class="rating-value">${escapeHtml(evaluation.score || '0')}</p>
              <div class="rating-stars" aria-label="Star rating">${ratingStars}</div>
            </aside>
          </div>
        `;
      };

      const openModal = () => {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
      };

      const closeModal = () => {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
      };

      document.querySelectorAll('.read-link[data-evaluation-url]').forEach((button) => {
        button.addEventListener('click', async () => {
          const evaluationUrl = button.getAttribute('data-evaluation-url');
          if (!evaluationUrl) {
            renderError('Review not found.');
            openModal();
            return;
          }

          renderLoading('Loading the selected participant review...');
          openModal();

          try {
            const response = await fetch(evaluationUrl, {
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              },
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok || !payload.evaluation) {
              renderError(payload.message || 'Review not found.');
              return;
            }

            renderReview(payload.evaluation);
          } catch (error) {
            renderError('Review not found.');
          }
        });
      });

      closeButton.addEventListener('click', closeModal);
      modal.addEventListener('click', (event) => {
        if (event.target === modal) {
          closeModal();
        }
      });

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('open')) {
          closeModal();
        }
      });
    })();
  </script>
</body>

</html>
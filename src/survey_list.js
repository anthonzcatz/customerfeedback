/* Survey List Management */
(function(){
  document.addEventListener('DOMContentLoaded', function(){
    const surveyContainer = document.getElementById('surveyContainer');
    const paginationMount = document.getElementById('surveyPagination');
    const searchInput = document.getElementById('surveySearch');
    const sortSelect = document.getElementById('surveySort');
    const pageSizeSelect = document.getElementById('surveyPageSize');
    const msgWrap = document.getElementById('surveyMessage');
    const msgAlert = document.getElementById('surveyAlert');
    const msgText = document.getElementById('surveyText');
    const mobileFilterToggle = document.getElementById('mobileFilterToggle');
    const surveyControls = document.getElementById('surveyControls');

    let currentPage = 1;
    let pageSize = 10;
    let searchQuery = '';
    let sortKey = 'updated_desc'; // server already sorts by updated_at desc
    let isLoading = false;
    let isMobileFilterOpen = false;

    function isDarkMode(){
      try {
        // Alpine adds both 'b' and 'eh' when dark mode is on per body :class binding
        const body = document.body;
        const classDark = body && body.classList.contains('b') && body.classList.contains('eh');
        const stored = JSON.parse(localStorage.getItem('darkMode') || 'false');
        return !!(classDark || stored);
      } catch(e) {
        return false;
      }
    }

    function styleControl(el, dark){
      if (!el) return;
      el.style.background = dark ? '#111827' : '#ffffff';
      el.style.color = dark ? '#e5e7eb' : '#111827';
      el.style.borderColor = dark ? '#374151' : '#d1d5db';
      el.style.outline = 'none';
    }

    function styleCard(card, dark){
      if (!card) return;
      card.style.background = dark ? '#111827' : '#ffffff';
      card.style.borderColor = dark ? '#374151' : '#e5e7eb';
      
      // Mobile-specific text sizing
      const isMobile = window.innerWidth <= 768;
      const isSmallMobile = window.innerWidth <= 480;
      
      // Adjust inner text colors
      const title = card.querySelector('h3');
      const desc = card.querySelector('p');
      const meta = card.querySelectorAll('span');
      
      if (title) {
        title.style.color = dark ? '#f9fafb' : '#111827';
        title.style.textShadow = dark ? '0 1px 2px rgba(0, 0, 0, 0.3)' : '0 1px 2px rgba(0, 0, 0, 0.1)';
        
        // Mobile text sizing - ensure single line
        if (isSmallMobile) {
          title.style.fontSize = '0.8rem';
          title.style.lineHeight = '1.1';
          title.style.whiteSpace = 'nowrap';
          title.style.overflow = 'hidden';
          title.style.textOverflow = 'ellipsis';
        } else if (isMobile) {
          title.style.fontSize = '0.9rem';
          title.style.lineHeight = '1.2';
          title.style.whiteSpace = 'nowrap';
          title.style.overflow = 'hidden';
          title.style.textOverflow = 'ellipsis';
        }
      }
      
      if (desc) {
        desc.style.color = dark ? '#d1d5db' : '#374151';
        if (isMobile) {
          desc.style.fontSize = '0.875rem';
          desc.style.lineHeight = '1.4';
        }
      }
      
      meta.forEach(m => {
        m.style.color = dark ? '#d1d5db' : '#374151';
        m.style.fontWeight = '500';
        if (isMobile) {
          m.style.fontSize = '0.75rem';
          m.style.whiteSpace = 'nowrap';
          m.style.overflow = 'hidden';
          m.style.textOverflow = 'ellipsis';
        }
        if (isSmallMobile) {
          m.style.fontSize = '0.7rem';
          m.style.whiteSpace = 'nowrap';
          m.style.overflow = 'hidden';
          m.style.textOverflow = 'ellipsis';
        }
      });
      
      // Primary button remains blue but ensure readable on dark
      const btn = card.querySelector('.take-survey-btn');
      if (btn) {
        btn.style.background = '#3b82f6 !important';
        btn.style.color = '#f8fafc !important';
        
        // Mobile button text sizing
        if (isSmallMobile) {
          btn.style.fontSize = '0.8rem';
          btn.style.padding = '0.5rem 0.75rem';
        } else if (isMobile) {
          btn.style.fontSize = '0.875rem';
          btn.style.padding = '0.6rem 1rem';
        }
        
        // Also update the spans inside the button
        const spans = btn.querySelectorAll('span');
        spans.forEach(span => {
          span.style.color = '#f8fafc !important';
        });
      }
    }

    function applyTheme(){
      const dark = isDarkMode();
      // Cards
      document.querySelectorAll('.survey-card').forEach(card => styleCard(card, dark));
      // Controls
      styleControl(searchInput, dark);
      styleControl(sortSelect, dark);
      styleControl(pageSizeSelect, dark);
      // Pagination buttons
      if (paginationMount){
        paginationMount.querySelectorAll('button').forEach(btn => {
          btn.style.background = (!btn.disabled) ? (dark ? '#111827' : '#ffffff') : (dark ? '#0b1220' : '#f9fafb');
          btn.style.color = dark ? '#e5e7eb' : '#111827';
          btn.style.borderColor = dark ? '#374151' : '#d1d5db';
        });
        const info = paginationMount.querySelector('span');
        if (info) {
          info.style.color = dark ? '#d1d5db' : '#374151';
          info.style.fontWeight = '500';
        }
      }
    }

    function showMessage(text, success){
      if (!msgWrap || !msgAlert || !msgText) return;
      msgText.innerHTML = text;
      msgAlert.style.backgroundColor = success ? '#10b981' : '#ef4444';
      msgAlert.style.color = '#ffffff';
      msgWrap.style.display = 'block';
      msgWrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearMessage(){
      if (msgWrap) msgWrap.style.display = 'none';
    }

    function formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      });
    }

    function createSurveyCard(survey) {
      const card = document.createElement('div');
      card.className = 'survey-card';
      card.style.cssText = `
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 0;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        overflow: hidden;
      `;
      card.setAttribute('role', 'listitem');

      // Create animated background
      const bgElement = document.createElement('div');
      bgElement.style.cssText = `
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.1), transparent);
        transition: left 0.6s ease;
        pointer-events: none;
      `;
      card.appendChild(bgElement);

      card.innerHTML += `
        <div style="
          padding: 2rem;
          position: relative;
          z-index: 1;
        ">
          <!-- Header with icon -->
          <div style="
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
          ">
            <div style="
              width: 48px;
              height: 48px;
              background: linear-gradient(135deg, #3b82f6, #8b5cf6);
              border-radius: 12px;
              display: flex;
              align-items: center;
              justify-content: center;
              color: white;
              font-size: 1.5rem;
              box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            ">📋</div>
            <div style="flex: 1;">
              <h3 style="
                font-size: 1.5rem;
                font-weight: 700;
                margin: 0 0 0.5rem 0;
                color: #111827;
                line-height: 1.2;
                text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
              ">
                ${survey.title}
              </h3>
              <div style="
                display: flex;
                align-items: center;
                gap: 1rem;
                font-size: 0.875rem;
                color: #374151;
                font-weight: 500;
              ">
                <span style="
                  display: flex;
                  align-items: center;
                  gap: 0.25rem;
                  background: rgba(59, 130, 246, 0.1);
                  padding: 0.25rem 0.75rem;
                  border-radius: 20px;
                  color: #2563eb;
                  font-weight: 600;
                ">
                  📊 ${survey.question_count} questions
                </span>
                <span style="
                  display: flex;
                  align-items: center;
                  gap: 0.25rem;
                  font-weight: 500;
                ">
                  📅 Updated ${formatDate(survey.updated_at)}
                </span>
              </div>
            </div>
          </div>

          <!-- Description -->
          <p style="
            margin: 0 0 1.5rem 0;
            line-height: 1.6;
            color: #374151;
            font-size: 1rem;
            font-weight: 500;
          ">
            ${survey.description || 'No description available for this survey.'}
          </p>

          <!-- Action button -->
          <div style="
            display: flex;
            justify-content: flex-end;
          ">
            <button class="take-survey-btn" data-survey-id="${survey.survey_id}" 
                    style="
                      background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
                      color: #f8fafc !important;
                      padding: 0.75rem 2rem;
                      border: none !important;
                      border-radius: 12px;
                      font-size: 1rem;
                      font-weight: 600;
                      cursor: pointer;
                      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
                      position: relative;
                      overflow: hidden;
                    ">
              <span style="display: flex; align-items: center; gap: 0.5rem; color: #f8fafc !important;">
                <span style="color: #f8fafc !important;">Start Survey</span>
                <span style="font-size: 1.125rem; color: #f8fafc !important;">🚀</span>
              </span>
            </button>
          </div>
        </div>
      `;

      // apply theme immediately
      styleCard(card, isDarkMode());

      // Enhanced hover effects
      card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-4px)';
        card.style.boxShadow = '0 12px 28px rgba(0, 0, 0, 0.12)';
        card.style.borderColor = '#3b82f6';
        bgElement.style.left = '100%';
        
        // Button hover effect
        const btn = card.querySelector('.take-survey-btn');
        if (btn) {
          btn.style.transform = 'scale(1.05)';
          btn.style.boxShadow = '0 6px 20px rgba(59, 130, 246, 0.4)';
        }
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0)';
        card.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.05)';
        card.style.borderColor = '#e2e8f0';
        bgElement.style.left = '-100%';
        
        // Button reset
        const btn = card.querySelector('.take-survey-btn');
        if (btn) {
          btn.style.transform = 'scale(1)';
          btn.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.3)';
        }
      });

      // Add click handler for the entire card
      card.addEventListener('click', (e) => {
        if (!e.target.classList.contains('take-survey-btn')) {
          const btn = card.querySelector('.take-survey-btn');
          btn.click();
        }
      });

      return card;
    }

    function renderPagination(pagination) {
      if (!paginationMount) return;
      paginationMount.innerHTML = '';

      const wrapper = document.createElement('div');
      wrapper.style.cssText = `
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        border-radius: 16px;
        border: 2px solid #e2e8f0;
        margin-top: 2rem;
      `;

      const prevBtn = document.createElement('button');
      prevBtn.innerHTML = '<span style="display: flex; align-items: center; gap: 0.5rem;">← Previous</span>';
      prevBtn.disabled = !pagination.has_previous;
      prevBtn.style.cssText = `
        padding: 0.75rem 1.5rem;
        border: 2px solid ${prevBtn.disabled ? '#e2e8f0' : '#d1d5db'};
        background: ${prevBtn.disabled ? '#f9fafb' : 'white'};
        border-radius: 12px;
        cursor: ${prevBtn.disabled ? 'not-allowed' : 'pointer'};
        font-weight: 600;
        transition: all 0.3s ease;
        color: ${prevBtn.disabled ? '#9ca3af' : '#374151'};
      `;
      
      if (!prevBtn.disabled) {
        prevBtn.addEventListener('mouseenter', () => {
          prevBtn.style.background = '#f3f4f6';
          prevBtn.style.borderColor = '#3b82f6';
          prevBtn.style.transform = 'translateY(-1px)';
        });
        prevBtn.addEventListener('mouseleave', () => {
          prevBtn.style.background = 'white';
          prevBtn.style.borderColor = '#d1d5db';
          prevBtn.style.transform = 'translateY(0)';
        });
      }
      
      prevBtn.addEventListener('click', () => pagination.has_previous && loadSurveys(pagination.current_page - 1));

      const pageInfo = document.createElement('div');
      pageInfo.innerHTML = `
        <div style="
          display: flex;
          align-items: center;
          gap: 0.75rem;
          padding: 0.75rem 1.5rem;
          background: white;
          border-radius: 12px;
          border: 2px solid #e2e8f0;
          font-weight: 500;
          color: #374151;
        ">
          <span style="font-size: 1.125rem;">📄</span>
          <span>Page ${pagination.current_page} of ${pagination.total_pages}</span>
          <span style="color: #6b7280;">•</span>
          <span style="color: #6b7280;">${pagination.total_items} surveys</span>
        </div>
      `;

      const nextBtn = document.createElement('button');
      nextBtn.innerHTML = '<span style="display: flex; align-items: center; gap: 0.5rem;">Next →</span>';
      nextBtn.disabled = !pagination.has_next;
      nextBtn.style.cssText = `
        padding: 0.75rem 1.5rem;
        border: 2px solid ${nextBtn.disabled ? '#e2e8f0' : '#d1d5db'};
        background: ${nextBtn.disabled ? '#f9fafb' : 'white'};
        border-radius: 12px;
        cursor: ${nextBtn.disabled ? 'not-allowed' : 'pointer'};
        font-weight: 600;
        transition: all 0.3s ease;
        color: ${nextBtn.disabled ? '#9ca3af' : '#374151'};
      `;
      
      if (!nextBtn.disabled) {
        nextBtn.addEventListener('mouseenter', () => {
          nextBtn.style.background = '#f3f4f6';
          nextBtn.style.borderColor = '#3b82f6';
          nextBtn.style.transform = 'translateY(-1px)';
        });
        nextBtn.addEventListener('mouseleave', () => {
          nextBtn.style.background = 'white';
          nextBtn.style.borderColor = '#d1d5db';
          nextBtn.style.transform = 'translateY(0)';
        });
      }
      
      nextBtn.addEventListener('click', () => pagination.has_next && loadSurveys(pagination.current_page + 1));

      wrapper.appendChild(prevBtn);
      wrapper.appendChild(pageInfo);
      wrapper.appendChild(nextBtn);
      paginationMount.appendChild(wrapper);
    }

    function applyClientSort(surveys) {
      if (sortKey === 'title_asc') {
        return surveys.slice().sort((a,b) => (a.title || '').localeCompare(b.title || ''));
      }
      if (sortKey === 'title_desc') {
        return surveys.slice().sort((a,b) => (b.title || '').localeCompare(a.title || ''));
      }
      return surveys; // updated_desc handled by server
    }

    function setUrlState() {
      const params = new URLSearchParams(window.location.search);
      params.set('page', String(currentPage));
      params.set('limit', String(pageSize));
      if (searchQuery) params.set('search', searchQuery); else params.delete('search');
      params.set('sort', sortKey);
      const newUrl = `${window.location.pathname}?${params.toString()}`;
      window.history.replaceState({}, '', newUrl);
    }

    function loadSurveys(page = 1) {
      if (isLoading) return;
      isLoading = true;
      clearMessage();

      const params = new URLSearchParams({
        page: String(page),
        limit: String(pageSize)
      });
      if (searchQuery) params.set('search', searchQuery);

      surveyContainer.innerHTML = `
        <div class="loading-state">
          <div class="loading-spinner"></div>
          <p>Loading surveys...</p>
        </div>
      `;
      if (paginationMount) paginationMount.innerHTML = '';

      fetch(`api/surveys/list_surveys.php?${params.toString()}`)
        .then(r => r.json())
        .then(data => {
          if (data.success && data.data.surveys) {
            const sorted = applyClientSort(data.data.surveys);
            renderSurveys(sorted, data.data.pagination);
            currentPage = page;
            setUrlState();
          } else {
            surveyContainer.innerHTML = `
              <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3 style="margin: 0 0 0.5rem 0; color: #374151; font-size: 1.25rem;">No surveys found</h3>
                <p style="margin: 0;">Try adjusting your search criteria or check back later.</p>
              </div>
            `;
          }
        })
        .catch(err => {
          console.error('Error loading surveys:', err);
          showMessage('Failed to load surveys. Please try again.', false);
          surveyContainer.innerHTML = `
            <div class="empty-state">
              <div class="empty-icon">⚠️</div>
              <h3 style="margin: 0 0 0.5rem 0; color: #ef4444; font-size: 1.25rem;">Error loading surveys</h3>
              <p style="margin: 0;">Please try refreshing the page or contact support if the problem persists.</p>
            </div>
          `;
        })
        .finally(() => {
          isLoading = false;
        });
    }

    function renderSurveys(surveys, pagination) {
      surveyContainer.innerHTML = '';

      if (surveys.length === 0) {
        surveyContainer.innerHTML = `
          <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h3 style="margin: 0 0 0.5rem 0; color: #374151; font-size: 1.25rem;">No surveys available</h3>
            <p style="margin: 0;">There are no surveys available at the moment. Check back later!</p>
          </div>
        `;
        return;
      }

      // Create survey cards
      const surveysGrid = document.createElement('div');
      surveys.forEach(survey => {
        const card = createSurveyCard(survey);
        surveysGrid.appendChild(card);
      });
      surveyContainer.appendChild(surveysGrid);

      // Render pagination
      if (pagination && pagination.total_pages > 1) {
        renderPagination(pagination);
      } else if (paginationMount) {
        paginationMount.innerHTML = '';
      }

      // Re-apply theme to new elements
      applyTheme();

      // Add event listeners for survey buttons
      surveyContainer.addEventListener('click', (e) => {
        if (e.target.classList.contains('take-survey-btn')) {
          e.preventDefault();
          e.stopPropagation();
          
          const surveyId = e.target.getAttribute('data-survey-id');
          
          // Navigate to survey with loading state
          e.target.disabled = true;
          e.target.textContent = 'Loading...';
          
          // Navigate to survey using survey_id only
          window.location.href = `surveys.php?survey_id=${surveyId}`;
        }
      });
    }

    // Wire up controls
    // Initialize from URL/localStorage
    try {
      const params = new URLSearchParams(window.location.search);
      currentPage = Math.max(1, parseInt(params.get('page') || '1', 10));
      pageSize = Math.min(50, Math.max(5, parseInt(params.get('limit') || (localStorage.getItem('survey_page_size') || '10'), 10)));
      searchQuery = params.get('search') || '';
      sortKey = params.get('sort') || (localStorage.getItem('survey_sort') || 'updated_desc');
    } catch(e) {
      // noop
    }

    if (pageSizeSelect) {
      pageSizeSelect.value = String(pageSize);
      pageSizeSelect.addEventListener('change', () => {
        pageSize = parseInt(pageSizeSelect.value, 10);
        localStorage.setItem('survey_page_size', String(pageSize));
        loadSurveys(1);
      });
    }

    if (sortSelect) {
      sortSelect.value = sortKey;
      sortSelect.addEventListener('change', () => {
        sortKey = sortSelect.value;
        localStorage.setItem('survey_sort', sortKey);
        loadSurveys(1);
      });
    }

    if (searchInput) {
      searchInput.value = searchQuery;
      let searchTimeout;
      searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
          searchQuery = (e.target.value || '').trim();
          loadSurveys(1);
        }, 300);
      });
    }

    // Initial load
    loadSurveys(currentPage);

    // Observe body class changes to re-apply theme on darkMode toggles
    try {
      const mo = new MutationObserver(() => applyTheme());
      mo.observe(document.body, { attributes: true, attributeFilter: ['class'] });
    } catch(e) { /* no-op */ }
    
    // Add resize listener to reapply mobile styling when window is resized
    window.addEventListener('resize', () => {
      applyTheme(); // This will reapply mobile-specific styling
      
      // Handle mobile filter visibility on resize
      if (mobileFilterToggle && surveyControls) {
        if (window.innerWidth <= 768) {
          // Mobile view - hide filter by default
          surveyControls.classList.remove('show');
          surveyControls.style.display = 'none';
          mobileFilterToggle.style.display = 'block';
          if (!isMobileFilterOpen) {
            mobileFilterToggle.innerHTML = '🔍 Search & Filter Surveys <span class="toggle-icon">▼</span>';
            mobileFilterToggle.classList.remove('expanded');
          }
        } else {
          // Desktop view - always show filter
          surveyControls.classList.add('show');
          surveyControls.style.display = 'block';
          mobileFilterToggle.style.display = 'none';
          isMobileFilterOpen = false;
        }
      }
    });
    
    // Mobile filter toggle functionality
    function initMobileFilter() {
      const toggle = document.getElementById('mobileFilterToggle');
      const controls = document.getElementById('surveyControls');
      
      if (!toggle || !controls) {
        console.log('Mobile filter elements not found:', toggle, controls);
        return;
      }
      
      console.log('Mobile filter elements found:', toggle, controls);
      
      // Remove any existing event listeners
      const newToggle = toggle.cloneNode(true);
      toggle.parentNode.replaceChild(newToggle, toggle);
      
      newToggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Mobile filter toggle clicked, current state:', isMobileFilterOpen);
        isMobileFilterOpen = !isMobileFilterOpen;
        
        if (isMobileFilterOpen) {
          controls.classList.add('show');
          controls.style.display = 'block';
          controls.style.visibility = 'visible';
          controls.style.opacity = '1';
          controls.style.height = 'auto';
          controls.style.overflow = 'visible';
          controls.style.maxHeight = 'none';
          controls.setAttribute('data-show', 'true');
          newToggle.classList.add('expanded');
          newToggle.innerHTML = '🔍 Hide Search & Filter <span class="toggle-icon">▲</span>';
          console.log('Filter opened, classes:', controls.className);
        } else {
          controls.classList.remove('show');
          controls.style.display = 'none';
          controls.style.visibility = 'hidden';
          controls.style.opacity = '0';
          controls.style.height = '0';
          controls.style.overflow = 'hidden';
          controls.setAttribute('data-show', 'false');
          newToggle.classList.remove('expanded');
          newToggle.innerHTML = '🔍 Search & Filter Surveys <span class="toggle-icon">▼</span>';
          console.log('Filter closed, classes:', controls.className);
        }
      });
      
      // Initialize mobile filter state
      if (window.innerWidth <= 768) {
        controls.classList.remove('show');
        controls.style.display = 'none';
        controls.style.visibility = 'hidden';
        controls.style.opacity = '0';
        newToggle.innerHTML = '🔍 Search & Filter Surveys <span class="toggle-icon">▼</span>';
        console.log('Initialized mobile filter as hidden');
      } else {
        controls.classList.add('show');
        controls.style.display = 'block';
        controls.style.visibility = 'visible';
        controls.style.opacity = '1';
        console.log('Initialized desktop filter as visible');
      }
    }
    
    // Initialize mobile filter
    initMobileFilter();
    
    // Apply theme on first paint
    applyTheme();
  });
})();

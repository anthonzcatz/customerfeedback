/* Survey Rendering and Submission */
(function(){
  document.addEventListener('DOMContentLoaded', function(){
    const root = document.getElementById('surveyRoot');
    if (!root) return;

    const surveyContainer = document.getElementById('surveyContainer');
    const msgWrap = document.getElementById('surveyMessage');
    const msgAlert = document.getElementById('surveyAlert');
    const msgText = document.getElementById('surveyText');

    const surveyId = root.getAttribute('data-survey-id') || '';

    // Enhanced back button functionality for mobile
    function setupBackButton() {
      const backButton = document.getElementById('backButton');
      if (backButton) {
        // Remove any existing event listeners
        backButton.removeEventListener('click', handleBackClick);
        backButton.removeEventListener('touchend', handleBackClick);
        
        // Add click event
        backButton.addEventListener('click', handleBackClick);
        
        // Add touchend event for better mobile support
        backButton.addEventListener('touchend', function(e) {
          e.preventDefault();
          handleBackClick(e);
        });
        
        // Prevent double-tap zoom on mobile
        let lastTouchEnd = 0;
        backButton.addEventListener('touchend', function(event) {
          const now = (new Date()).getTime();
          if (now - lastTouchEnd <= 300) {
            event.preventDefault();
          }
          lastTouchEnd = now;
        }, false);
      }
    }
    
    function handleBackClick(e) {
      e.preventDefault();
      e.stopPropagation();
      
      // Add loading state
      const backButton = document.getElementById('backButton');
      if (backButton) {
        const originalText = backButton.textContent;
        backButton.textContent = 'Loading...';
        backButton.style.pointerEvents = 'none';
        
        // Navigate after short delay to show loading state
        setTimeout(() => {
          window.location.href = 'survey_list.php';
        }, 100);
      }
    }
    
    // Initialize back button
    setupBackButton();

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

    function showEnhancedSuccessMessage(){
      if (!surveyContainer) return;
      
      // Create success container
      const successContainer = document.createElement('div');
      successContainer.className = 'success-message-container';
      successContainer.style.cssText = `
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 2rem;
        text-align: center;
        min-height: 400px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        color: white;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
      `;
      
      // Add animated background elements
      const bgElements = document.createElement('div');
      bgElements.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        overflow: hidden;
        z-index: 1;
      `;
      
      // Create floating circles
      for(let i = 0; i < 5; i++) {
        const circle = document.createElement('div');
        circle.style.cssText = `
          position: absolute;
          width: ${Math.random() * 100 + 50}px;
          height: ${Math.random() * 100 + 50}px;
          background: rgba(255,255,255,0.1);
          border-radius: 50%;
          top: ${Math.random() * 100}%;
          left: ${Math.random() * 100}%;
          animation: float ${Math.random() * 3 + 2}s ease-in-out infinite;
          animation-delay: ${Math.random() * 2}s;
        `;
        bgElements.appendChild(circle);
      }
      
      successContainer.appendChild(bgElements);
      
      // Success icon
      const iconContainer = document.createElement('div');
      iconContainer.style.cssText = `
        position: relative;
        z-index: 2;
        margin-bottom: 2rem;
      `;
      
      const icon = document.createElement('div');
      icon.style.cssText = `
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        animation: bounceIn 0.8s ease-out;
      `;
      
      const checkmark = document.createElement('div');
      checkmark.innerHTML = `
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" fill="white"/>
        </svg>
      `;
      checkmark.style.cssText = `
        animation: checkmark 0.6s ease-out 0.3s both;
      `;
      
      icon.appendChild(checkmark);
      iconContainer.appendChild(icon);
      successContainer.appendChild(iconContainer);
      
      // Success title
      const title = document.createElement('h2');
      title.textContent = 'Survey Completed!';
      title.style.cssText = `
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 0 1rem 0;
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease-out 0.4s both;
      `;
      successContainer.appendChild(title);
      
      // Success message
      const message = document.createElement('p');
      message.textContent = 'Thank you for taking the time to share your feedback. Your response has been successfully submitted and will help us improve our services.';
      message.style.cssText = `
        font-size: 1.125rem;
        line-height: 1.6;
        margin: 0 0 2rem 0;
        max-width: 500px;
        opacity: 0.9;
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease-out 0.6s both;
      `;
      successContainer.appendChild(message);
      
      // Action buttons
      const buttonContainer = document.createElement('div');
      buttonContainer.style.cssText = `
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center;
        position: relative;
        z-index: 2;
        animation: fadeInUp 0.8s ease-out 0.8s both;
      `;
      
      const homeBtn = document.createElement('a');
      homeBtn.href = 'index.php';
      homeBtn.textContent = '← Back to Home';
      homeBtn.style.cssText = `
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: rgba(255,255,255,0.2);
        color: white;
        text-decoration: none;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 1px solid rgba(255,255,255,0.3);
      `;
      
      const surveyListBtn = document.createElement('a');
      surveyListBtn.href = 'survey_list.php';
      surveyListBtn.textContent = 'View More Surveys';
      surveyListBtn.style.cssText = `
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        background: white;
        color: #667eea;
        text-decoration: none;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      `;
      
      // Add hover effects
      homeBtn.addEventListener('mouseenter', () => {
        homeBtn.style.background = 'rgba(255,255,255,0.3)';
        homeBtn.style.transform = 'translateY(-2px)';
      });
      homeBtn.addEventListener('mouseleave', () => {
        homeBtn.style.background = 'rgba(255,255,255,0.2)';
        homeBtn.style.transform = 'translateY(0)';
      });
      
      surveyListBtn.addEventListener('mouseenter', () => {
        surveyListBtn.style.transform = 'translateY(-2px)';
        surveyListBtn.style.boxShadow = '0 6px 20px rgba(0,0,0,0.2)';
      });
      surveyListBtn.addEventListener('mouseleave', () => {
        surveyListBtn.style.transform = 'translateY(0)';
        surveyListBtn.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
      });
      
      buttonContainer.appendChild(homeBtn);
      buttonContainer.appendChild(surveyListBtn);
      successContainer.appendChild(buttonContainer);
      
      // Replace survey container content
      surveyContainer.innerHTML = '';
      surveyContainer.appendChild(successContainer);
      
      // Add CSS animations
      if (!document.getElementById('success-animations')) {
        const style = document.createElement('style');
        style.id = 'success-animations';
        style.textContent = `
          @keyframes bounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            50% { transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); opacity: 1; }
          }
          
          @keyframes checkmark {
            0% { transform: scale(0); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
          }
          
          @keyframes fadeInUp {
            0% { 
              transform: translateY(30px); 
              opacity: 0; 
            }
            100% { 
              transform: translateY(0); 
              opacity: 1; 
            }
          }
          
          @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
          }
        `;
        document.head.appendChild(style);
      }
    }

    function fetchSurvey(){
      if (!surveyId) {
        // No survey specified, redirect to survey list
        window.location.href = 'survey_list.php';
        return Promise.reject('No survey specified');
      }

      const params = new URLSearchParams();
      params.set('survey_id', surveyId);

      return fetch('api/surveys/get_survey.php?' + params.toString())
        .then(r => r.json());
    }

    function renderSurvey(survey){
      if (!survey || !survey.survey || !Array.isArray(survey.questions)){
        surveyContainer.innerHTML = '<p>Survey not found.</p>';
        return;
      }
      const s = survey.survey;
      const qs = survey.questions.sort((a,b) => (a.position||0)-(b.position||0));
      
      // Survey wizard state
      let currentQuestionIndex = 0;
      let surveyAnswers = {};

      const form = document.createElement('form');
      form.id = 'surveyForm';
      form.className = 'survey-form survey-wizard';

      // Create wizard container
      const wizardContainer = document.createElement('div');
      wizardContainer.className = 'survey-wizard-container';
      
      // Progress indicator
      const progressContainer = document.createElement('div');
      progressContainer.className = 'survey-progress';
      progressContainer.style.textAlign = 'center';
      progressContainer.style.marginBottom = '2rem';
      
      const progressBar = document.createElement('div');
      progressBar.className = 'progress-bar';
      progressBar.style.width = '100%';
      progressBar.style.height = '4px';
      progressBar.style.backgroundColor = '#e5e7eb';
      progressBar.style.borderRadius = '2px';
      progressBar.style.overflow = 'hidden';
      
      const progressFill = document.createElement('div');
      progressFill.className = 'progress-fill';
      progressFill.style.height = '100%';
      progressFill.style.backgroundColor = '#3b82f6';
      progressFill.style.transition = 'width 0.3s ease';
      progressFill.style.width = '0%';
      
      progressBar.appendChild(progressFill);
      progressContainer.appendChild(progressBar);
      
      const progressText = document.createElement('div');
      progressText.className = 'progress-text';
      progressText.style.marginTop = '0.5rem';
      progressText.style.fontSize = '0.875rem';
      progressText.style.color = '#6b7280';
      progressContainer.appendChild(progressText);
      
      wizardContainer.appendChild(progressContainer);
      
      // Question container
      const questionContainer = document.createElement('div');
      questionContainer.className = 'question-container';
      questionContainer.style.minHeight = '300px';
      wizardContainer.appendChild(questionContainer);
      
      // Navigation buttons
      const navContainer = document.createElement('div');
      navContainer.className = 'survey-navigation';
      navContainer.style.display = 'flex';
      navContainer.style.justifyContent = 'space-between';
      navContainer.style.marginTop = '0.5rem';
      navContainer.style.gap = '1rem';
      
      const backBtn = document.createElement('button');
      backBtn.type = 'button';
      backBtn.className = 'nav-btn back-btn';
      backBtn.textContent = '← Back';
      backBtn.style.display = 'none';
      backBtn.style.padding = '0.4rem 0.75rem';
      backBtn.style.border = '1px solid #d1d5db';
      backBtn.style.backgroundColor = 'white';
      backBtn.style.color = '#374151';
      backBtn.style.borderRadius = '0.5rem';
      backBtn.style.cursor = 'pointer';
      backBtn.style.fontSize = '0.9rem';
      
      const nextBtn = document.createElement('button');
      nextBtn.type = 'button';
      nextBtn.className = 'nav-btn next-btn';
      nextBtn.textContent = 'Next →';
      nextBtn.style.padding = '0.4rem 0.75rem';
      nextBtn.style.border = 'none';
      nextBtn.style.backgroundColor = '#3b82f6';
      nextBtn.style.color = 'white';
      nextBtn.style.borderRadius = '0.5rem';
      nextBtn.style.cursor = 'pointer';
      nextBtn.style.fontSize = '0.9rem';
      nextBtn.style.opacity = '0.5';
      nextBtn.disabled = true;
      
      navContainer.appendChild(backBtn);
      navContainer.appendChild(nextBtn);
      wizardContainer.appendChild(navContainer);
      
      form.appendChild(wizardContainer);

      // Wizard functions
      function updateProgress() {
        const progress = ((currentQuestionIndex + 1) / qs.length) * 100;
        progressFill.style.width = progress + '%';
        progressText.textContent = `Question ${currentQuestionIndex + 1} of ${qs.length}`;
      }
      
      // Debounce mechanism to prevent double-taps
      let lastSelectionTime = 0;
      let lastSelectedRadio = null;
      
      // Dedicated function to handle radio button selection
      function selectRadioButton(radioButton, container) {
        const now = Date.now();
        
        // Prevent double-tap issues - ignore if same radio was clicked within 300ms
        if (radioButton === lastSelectedRadio && (now - lastSelectionTime) < 300) {
          return;
        }
        
        lastSelectionTime = now;
        lastSelectedRadio = radioButton;
        
        // First, ensure we're working with the correct radio button
        const targetRadio = document.getElementById(radioButton.id);
        if (!targetRadio) {
          return;
        }
        
        // Uncheck all radio buttons in the same group
        const allRadiosInGroup = document.querySelectorAll(`input[name="${radioButton.name}"]`);
        
        allRadiosInGroup.forEach((radio) => {
          radio.checked = false;
          radio.removeAttribute('checked');
        });
        
        // Check the selected radio button
        targetRadio.checked = true;
        targetRadio.setAttribute('checked', 'checked');
        
        // Force the selection to stick
        setTimeout(() => {
          if (!targetRadio.checked) {
            targetRadio.checked = true;
            targetRadio.setAttribute('checked', 'checked');
          }
        }, 10);
        
        // Reset all labels in the container
        container.querySelectorAll('label').forEach(label => {
          label.style.backgroundColor = 'white';
          label.style.borderColor = '#e5e7eb';
          label.style.transform = 'translateY(0)';
          label.style.boxShadow = 'none';
          label.removeAttribute('data-selected');
        });
        
        // Highlight the selected label using the target radio button
        const selectedLabel = targetRadio.closest('label');
        if (selectedLabel) {
          selectedLabel.style.backgroundColor = '#eff6ff';
          selectedLabel.style.borderColor = '#3b82f6';
          selectedLabel.style.transform = 'translateY(-1px)';
          selectedLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
          selectedLabel.setAttribute('data-selected', 'true');
        } else {
          // Fallback: try to find label using the original radioButton parameter
          const fallbackLabel = radioButton.closest('label');
          if (fallbackLabel) {
            fallbackLabel.style.backgroundColor = '#eff6ff';
            fallbackLabel.style.borderColor = '#3b82f6';
            fallbackLabel.style.transform = 'translateY(-1px)';
            fallbackLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
            fallbackLabel.setAttribute('data-selected', 'true');
          }
        }
        
        // Force a change event
        targetRadio.dispatchEvent(new Event('change', { bubbles: true }));
        
        // Save the answer immediately
        saveCurrentAnswer();
        
        // Trigger validation
        validateCurrentQuestion();
        
        // Verify selection after a short delay
        setTimeout(() => {
          if (!targetRadio.checked) {
            targetRadio.checked = true;
            targetRadio.setAttribute('checked', 'checked');
            
            // Force visual update again
            const selectedLabel = targetRadio.closest('label');
            if (selectedLabel) {
              selectedLabel.setAttribute('data-selected', 'true');
              selectedLabel.style.backgroundColor = '#eff6ff';
              selectedLabel.style.borderColor = '#3b82f6';
              selectedLabel.style.transform = 'translateY(-1px)';
              selectedLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
            }
          }
        }, 100);
        
        // Additional verification for mobile
        setTimeout(() => {
          const selectedLabel = targetRadio.closest('label');
          if (selectedLabel && !selectedLabel.hasAttribute('data-selected')) {
            selectedLabel.setAttribute('data-selected', 'true');
            selectedLabel.style.backgroundColor = '#eff6ff';
            selectedLabel.style.borderColor = '#3b82f6';
            selectedLabel.style.transform = 'translateY(-1px)';
            selectedLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
          }
        }, 200);
      }

      function renderQuestion(index) {
        const q = qs[index];
        questionContainer.innerHTML = '';
        
        // Clear any previous radio button selections to prevent conflicts
        document.querySelectorAll('input[type="radio"]').forEach(radio => {
          radio.checked = false;
          radio.removeAttribute('checked');
        });
        
        // Clear any previous visual states
        document.querySelectorAll('label').forEach(label => {
          label.style.backgroundColor = '';
          label.style.borderColor = '';
          label.style.transform = '';
          label.style.boxShadow = '';
          label.removeAttribute('data-selected');
        });
        
        const questionDiv = document.createElement('div');
        questionDiv.className = 'question-wrapper';
        
        const label = document.createElement('label');
        label.className = 'rc ac survey-question';
        label.style.fontSize = '1.25rem';
        label.style.fontWeight = '600';
        label.style.marginBottom = '1.5rem';
        label.style.display = 'block';
        
        // Handle required asterisk with red color
        if (q.required) {
            label.innerHTML = q.question_text + ' <span style="color: #ef4444; font-weight: bold;">*</span>';
        } else {
            label.textContent = q.question_text;
        }
        
        questionDiv.appendChild(label);

        let inputEl = createInputElement(q);
        if (inputEl) {
          questionDiv.appendChild(inputEl);
        }
        
        questionContainer.appendChild(questionDiv);
        updateProgress();
        updateNavigationButtons();
      }

      function createInputElement(q) {
        let inputEl;
        
        switch(q.type){
          case 'text': {
            inputEl = document.createElement('textarea');
            inputEl.rows = 4;
            inputEl.className = 'vd ph sg zk xm _g ch pm hm dm dn em pl/50 ci';
            inputEl.style.maxWidth = '100%';
            inputEl.style.boxSizing = 'border-box';
            inputEl.style.width = '100%';
            inputEl.style.fontSize = '1rem';
            inputEl.style.padding = '0.75rem';
            inputEl.name = 'q_' + q.question_id;
            inputEl.id = 'q_' + q.question_id;
            if (q.required) inputEl.required = true;
            
            // Add event listener for validation
            inputEl.addEventListener('input', () => {
              validateCurrentQuestion();
            });
            break;
          }
          case 'single_choice': {
            const container = document.createElement('div');
            container.className = 'tc wf fg survey-single-choice';
            // Let CSS handle the layout - don't use !important in JavaScript
            container.style.display = 'grid';
            if (window.innerWidth <= 767) {
                container.style.gridTemplateColumns = 'repeat(2, 1fr)';
                container.style.gap = '0.5rem';
            } else {
                container.style.gridTemplateColumns = 'repeat(3, 1fr)';
                container.style.gap = '0.75rem';
            }
            container.style.flexDirection = 'unset';
            container.style.flexWrap = 'unset';
            container.style.width = '100%';
            container.style.maxWidth = '100%';
            
            let options = [];
            if (q.options_json) {
              try {
                const parsed = JSON.parse(q.options_json);
                options = Array.isArray(parsed) ? parsed : [];
              } catch(e) {
                console.warn('Invalid options_json for question', q.question_id);
              }
            }
            
            if (options.length === 0) {
              options = ['Option 1', 'Option 2', 'Option 3'];
            }
            
            options.forEach((option, idx) => {
              const lbl = document.createElement('label');
              lbl.htmlFor = 'q_' + q.question_id + '_' + idx; // Associate label with radio button
              lbl.style.display = 'flex';
              lbl.style.alignItems = 'center';
              lbl.style.justifyContent = 'flex-start';
              if (window.innerWidth <= 767) {
                // Mobile: 2-column layout
                lbl.style.padding = '0.5rem';
                lbl.style.fontSize = '0.875rem';
                lbl.style.minHeight = '36px';
              } else {
                // Desktop: 3-column layout
                lbl.style.padding = '0.75rem';
                lbl.style.fontSize = '1rem';
                lbl.style.minHeight = '48px';
              }
              lbl.style.textAlign = 'left';
              lbl.style.whiteSpace = 'normal';
              lbl.style.overflow = 'visible';
              lbl.style.border = '1px solid #e5e7eb';
              lbl.style.borderRadius = '0.375rem';
              lbl.style.cursor = 'pointer';
              lbl.style.transition = 'all 0.2s';
              
              const radio = document.createElement('input');
              radio.type = 'radio';
              radio.name = 'q_' + q.question_id;
              radio.id = 'q_' + q.question_id + '_' + idx;
              radio.value = typeof option === 'object' ? option.value : option;
              radio.required = !!q.required;
              
              // Style the radio button to be visible but styled
              radio.style.cssText = `
                width: 18px;
                height: 18px;
                margin-right: 0.5rem;
                margin-top: 0;
                margin-bottom: 0;
                flex-shrink: 0;
                cursor: pointer;
                accent-color: #3b82f6;
              `;
              
              // Add a data attribute for easier targeting
              radio.setAttribute('data-option-index', idx);
              radio.setAttribute('data-option-value', radio.value);
              
              const optionLabel = typeof option === 'object' ? option.label : option;
              
              const textSpan = document.createElement('span');
              textSpan.textContent = optionLabel;
              textSpan.style.cssText = `
                display: inline-block;
                line-height: 1.5;
                flex: 1;
                word-wrap: break-word;
                overflow-wrap: break-word;
                text-align: left;
              `;
              
              lbl.appendChild(radio);
              lbl.appendChild(textSpan);
              
              // Single unified click handler - no preventDefault to avoid conflicts with spoofer.js
              lbl.addEventListener('click', (e) => {
                // Only stop propagation, don't prevent default
                e.stopPropagation();
                
                // Use the dedicated selection function for all devices
                selectRadioButton(radio, container);
              }, { passive: false });
              
              // Touch handler for mobile - use touchend with passive: false
              let touchStartY = 0;
              let touchStartTime = 0;
              
              lbl.addEventListener('touchstart', (e) => {
                touchStartY = e.touches[0].clientY;
                touchStartTime = Date.now();
              }, { passive: true });
              
              lbl.addEventListener('touchend', (e) => {
                const touchEndTime = Date.now();
                const touchDuration = touchEndTime - touchStartTime;
                
                // Only trigger if it's a tap (not a scroll) - less than 200ms and minimal movement
                if (touchDuration < 200) {
                  // Prevent the click event from firing after touchend
                  e.preventDefault();
                  e.stopPropagation();
                  
                  selectRadioButton(radio, container);
                }
              }, { passive: false });
              
              container.appendChild(lbl);
            });
            inputEl = container;
            break;
          }
          case 'multi_choice': {
            const container = document.createElement('div');
            container.className = 'tc wf fg survey-multi-choice';
            container.style.display = 'grid';
            container.style.gridTemplateColumns = 'repeat(2, 1fr)';
            container.style.gap = '0.5rem';
            
            let options = [];
            if (q.options_json) {
              try {
                const parsed = JSON.parse(q.options_json);
                options = Array.isArray(parsed) ? parsed : [];
              } catch(e) {
                console.warn('Invalid options_json for question', q.question_id);
              }
            }
            
            if (options.length === 0) {
              options = ['Option 1', 'Option 2', 'Option 3'];
            }
            
            options.forEach((option, idx) => {
              const lbl = document.createElement('label');
              lbl.style.display = 'flex';
              lbl.style.alignItems = 'center';
              lbl.style.padding = '0.5rem';
              lbl.style.border = '1px solid #e5e7eb';
              lbl.style.borderRadius = '0.375rem';
              lbl.style.cursor = 'pointer';
              lbl.style.transition = 'all 0.2s';
              lbl.style.fontSize = '0.875rem';
              lbl.style.minHeight = '36px';
              
              const checkbox = document.createElement('input');
              checkbox.type = 'checkbox';
              checkbox.name = 'q_' + q.question_id + '[]';
              checkbox.value = typeof option === 'object' ? option.value : option;
              checkbox.style.marginRight = '0.5rem';
              checkbox.style.transform = 'scale(1.0)';
              checkbox.style.alignSelf = 'center';
              checkbox.style.verticalAlign = 'middle';
              checkbox.style.marginTop = '0';
              checkbox.style.marginBottom = '0';
              
              const optionLabel = typeof option === 'object' ? option.label : option;
              lbl.appendChild(checkbox);
              
              const textSpan = document.createElement('span');
              textSpan.textContent = optionLabel;
              textSpan.style.display = 'flex';
              textSpan.style.alignItems = 'center';
              textSpan.style.lineHeight = '1.5';
              lbl.appendChild(textSpan);
              
              // Update visual state on change
              checkbox.addEventListener('change', () => {
                if (checkbox.checked) {
                  lbl.style.backgroundColor = '#eff6ff';
                  lbl.style.borderColor = '#3b82f6';
                  lbl.style.transform = 'translateY(-1px)';
                  lbl.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
                  lbl.setAttribute('data-selected', 'true');
                } else {
                  lbl.style.backgroundColor = 'white';
                  lbl.style.borderColor = '#e5e7eb';
                  lbl.style.transform = 'translateY(0)';
                  lbl.style.boxShadow = 'none';
                  lbl.removeAttribute('data-selected');
                }
                validateCurrentQuestion();
              });
              
              container.appendChild(lbl);
            });
            inputEl = container;
            break;
          }
          case 'rating': {
            const container = document.createElement('div');
            container.className = 'tc wf fg survey-rating-container';
            container.style.display = 'flex';
            container.style.justifyContent = 'center';
            container.style.gap = '1rem';
            container.style.flexWrap = 'wrap';
            container.style.padding = '2rem 1.5rem';
            container.style.background = 'linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%)';
            container.style.borderRadius = '16px';
            container.style.border = '2px solid #e2e8f0';
            container.style.marginTop = '1rem';
            container.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.05)';
            
            let min = 1, max = 5;
            if (q.options_json) {
              try {
                const parsed = JSON.parse(q.options_json);
                if (parsed.config) {
                  min = parsed.config.min || 1;
                  max = parsed.config.max || 5;
                }
              } catch(e) {
                console.warn('Invalid options_json for rating question', q.question_id);
              }
            }
            
            for(let i = min; i <= max; i++){
              const lbl = document.createElement('label');
              lbl.htmlFor = 'q_' + q.question_id + '_rating_' + i; // Associate label with radio button
              lbl.style.display = 'flex';
              lbl.style.alignItems = 'center';
              lbl.style.justifyContent = 'center';
              lbl.style.width = '48px';
              lbl.style.height = '48px';
              lbl.style.border = '2px solid #e2e8f0';
              lbl.style.borderRadius = '50%';
              lbl.style.cursor = 'pointer';
              lbl.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
              lbl.style.fontSize = '1rem';
              lbl.style.fontWeight = 'bold';
              lbl.style.background = 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)';
              lbl.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.05)';
              lbl.style.position = 'relative';
              lbl.style.overflow = 'hidden';
              
              const radio = document.createElement('input');
              radio.type = 'radio';
              radio.name = 'q_' + q.question_id;
              radio.id = 'q_' + q.question_id + '_rating_' + i;
              radio.value = String(i);
              radio.required = !!q.required;
              
              // Hide radio but keep it accessible - rating uses custom visual instead
              radio.style.cssText = `
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
              `;
              
              const labelSpan = document.createElement('span');
              labelSpan.textContent = String(i);
              labelSpan.style.position = 'relative';
              labelSpan.style.zIndex = '1';
              lbl.appendChild(radio);
              lbl.appendChild(labelSpan);
              
              // Single unified click handler
              lbl.addEventListener('click', (e) => {
                e.stopPropagation();
                selectRadioButton(radio, container);
              }, { passive: false });
              
              // Touch handler for mobile
              let touchStartTime = 0;
              
              lbl.addEventListener('touchstart', (e) => {
                touchStartTime = Date.now();
              }, { passive: true });
              
              lbl.addEventListener('touchend', (e) => {
                const touchDuration = Date.now() - touchStartTime;
                
                // Only trigger if it's a tap (not a scroll)
                if (touchDuration < 200) {
                  e.preventDefault();
                  e.stopPropagation();
                  selectRadioButton(radio, container);
                }
              }, { passive: false });
              
              radio.addEventListener('change', () => {
                if (radio.checked) {
                  // Reset all labels in this specific container only
                  container.querySelectorAll('label').forEach(l => {
                    l.style.background = 'linear-gradient(135deg, #ffffff 0%, #f8fafc 100%)';
                    l.style.borderColor = '#e2e8f0';
                    l.style.color = '#374151';
                    l.style.transform = 'scale(1) translateY(0)';
                    l.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.05)';
                  });
                  
                  // Highlight selected rating
                  lbl.style.background = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
                  lbl.style.borderColor = '#3b82f6';
                  lbl.style.color = 'white';
                  lbl.style.transform = 'scale(1.1) translateY(-2px)';
                  lbl.style.boxShadow = '0 8px 25px rgba(59, 130, 246, 0.4)';
                }
                validateCurrentQuestion();
              });
              
              container.appendChild(lbl);
            }
            inputEl = container;
            break;
          }
          default: {
            inputEl = document.createElement('input');
            inputEl.type = 'text';
            inputEl.className = 'vd ph sg zk xm _g ch pm hm dm dn em pl/50 xi mi';
            inputEl.style.maxWidth = '100%';
            inputEl.style.boxSizing = 'border-box';
            inputEl.style.width = '100%';
            inputEl.style.fontSize = '1rem';
            inputEl.style.padding = '0.75rem';
            inputEl.name = 'q_' + q.question_id;
            inputEl.id = 'q_' + q.question_id;
            if (q.required) inputEl.required = true;
            
            inputEl.addEventListener('input', () => {
              validateCurrentQuestion();
            });
          }
        }
        
        return inputEl;
      }

      function validateCurrentQuestion() {
        const currentQ = qs[currentQuestionIndex];
        let isValid = true;
        
        if (currentQ.required) {
          switch(currentQ.type) {
            case 'text':
              const textInput = questionContainer.querySelector('textarea, input[type="text"]');
              isValid = textInput && textInput.value.trim() !== '';
              break;
            case 'single_choice':
              const radioInput = questionContainer.querySelector('input[type="radio"]:checked');
              isValid = radioInput !== null;
              break;
            case 'multi_choice':
              const checkboxes = questionContainer.querySelectorAll('input[type="checkbox"]:checked');
              isValid = checkboxes.length > 0;
              break;
            case 'rating':
              const ratingInput = questionContainer.querySelector('input[type="radio"]:checked');
              isValid = ratingInput !== null;
              break;
          }
        }
        
        // Update next button state
        if (currentQ.required) {
          nextBtn.disabled = !isValid;
          nextBtn.style.opacity = isValid ? '1' : '0.5';
          nextBtn.style.cursor = isValid ? 'pointer' : 'not-allowed';
              } else {
          nextBtn.disabled = false;
          nextBtn.style.opacity = '1';
          nextBtn.style.cursor = 'pointer';
        }
        
        return isValid;
      }

      function updateNavigationButtons() {
        // Back button
        if (currentQuestionIndex > 0) {
          backBtn.style.display = 'block';
        } else {
          backBtn.style.display = 'none';
        }
        
        // Next button text
        if (currentQuestionIndex === qs.length - 1) {
          nextBtn.textContent = 'Submit Survey';
          nextBtn.className = 'nav-btn next-btn submit-btn';
              } else {
          nextBtn.textContent = 'Next →';
          nextBtn.className = 'nav-btn next-btn';
        }
        
        // Validate current question
        validateCurrentQuestion();
      }

      function saveCurrentAnswer() {
        const currentQ = qs[currentQuestionIndex];
        const questionKey = 'q_' + currentQ.question_id;
        
        switch(currentQ.type) {
          case 'text':
            const textInput = questionContainer.querySelector('textarea, input[type="text"]');
            if (textInput) {
              surveyAnswers[questionKey] = textInput.value;
            }
            break;
          case 'single_choice':
            const radioInput = questionContainer.querySelector('input[type="radio"]:checked');
            if (radioInput) {
              surveyAnswers[questionKey] = radioInput.value;
            }
            break;
          case 'multi_choice':
            const checkboxes = questionContainer.querySelectorAll('input[type="checkbox"]:checked');
            surveyAnswers[questionKey] = Array.from(checkboxes).map(cb => cb.value);
            break;
          case 'rating':
            const ratingInput = questionContainer.querySelector('input[type="radio"]:checked');
            if (ratingInput) {
              surveyAnswers[questionKey] = ratingInput.value;
            }
            break;
        }
      }

      function loadAnswer() {
        const currentQ = qs[currentQuestionIndex];
        const questionKey = 'q_' + currentQ.question_id;
        const savedAnswer = surveyAnswers[questionKey];
        
        if (savedAnswer) {
          switch(currentQ.type) {
            case 'text':
              const textInput = questionContainer.querySelector('textarea, input[type="text"]');
              if (textInput) textInput.value = savedAnswer;
            break;
            case 'single_choice':
            case 'rating':
              const radioInput = questionContainer.querySelector(`input[type="radio"][value="${savedAnswer}"]`);
              if (radioInput) {
                radioInput.checked = true;
                radioInput.setAttribute('checked', 'checked');
                
                // Restore visual state for all screen sizes
                const container = radioInput.closest('.survey-single-choice, .survey-rating-container');
                if (container) {
                  // Reset all labels first
                  container.querySelectorAll('label').forEach(label => {
                    label.style.backgroundColor = 'white';
                    label.style.borderColor = '#e5e7eb';
                    label.style.transform = 'translateY(0)';
                    label.style.boxShadow = 'none';
                    label.removeAttribute('data-selected');
                  });
                  
                  // Highlight the selected label
                  const selectedLabel = radioInput.closest('label');
                  if (selectedLabel) {
                    selectedLabel.style.backgroundColor = '#eff6ff';
                    selectedLabel.style.borderColor = '#3b82f6';
                    selectedLabel.style.transform = 'translateY(-1px)';
                    selectedLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
                    selectedLabel.setAttribute('data-selected', 'true');
                  }
                }
              }
            break;
            case 'multi_choice':
              if (Array.isArray(savedAnswer)) {
                savedAnswer.forEach(value => {
                  const checkbox = questionContainer.querySelector(`input[type="checkbox"][value="${value}"]`);
                  if (checkbox) checkbox.checked = true;
                });
              }
              break;
          }
        }
        
        // Trigger validation after loading answer
        setTimeout(() => {
          validateCurrentQuestion();
          
          // Ensure visual state is properly restored for all screen sizes
          const currentQ = qs[currentQuestionIndex];
          if (currentQ.type === 'single_choice' || currentQ.type === 'rating') {
            const checkedRadio = questionContainer.querySelector('input[type="radio"]:checked');
            if (checkedRadio) {
              const container = checkedRadio.closest('.survey-single-choice, .survey-rating-container');
              if (container) {
                // Reset all labels first
                container.querySelectorAll('label').forEach(label => {
                  label.style.backgroundColor = 'white';
                  label.style.borderColor = '#e5e7eb';
                  label.style.transform = 'translateY(0)';
                  label.style.boxShadow = 'none';
                  label.removeAttribute('data-selected');
                });
                
                // Highlight the selected label
                const selectedLabel = checkedRadio.closest('label');
                if (selectedLabel) {
                  selectedLabel.style.backgroundColor = '#eff6ff';
                  selectedLabel.style.borderColor = '#3b82f6';
                  selectedLabel.style.transform = 'translateY(-1px)';
                  selectedLabel.style.boxShadow = '0 4px 12px rgba(59, 130, 246, 0.2)';
                  selectedLabel.setAttribute('data-selected', 'true');
                }
              }
            }
          }
        }, 100);
      }

      // Navigation event listeners
      nextBtn.addEventListener('click', () => {
        if (currentQuestionIndex === qs.length - 1) {
          // Submit survey
          submitSurvey();
        } else {
          saveCurrentAnswer();
          currentQuestionIndex++;
          renderQuestion(currentQuestionIndex);
          loadAnswer();
          
          // Auto-scroll to top to show the new question
          setTimeout(() => {
            window.scrollTo({
              top: 0,
              behavior: 'smooth'
            });
          }, 150);
        }
      });

      backBtn.addEventListener('click', () => {
        saveCurrentAnswer();
        currentQuestionIndex--;
        renderQuestion(currentQuestionIndex);
        loadAnswer();
        
        // Auto-scroll to top to show the previous question
        setTimeout(() => {
          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          });
        }, 150);
      });

      // Initialize first question
      renderQuestion(0);
      
      // Force 2-column layout for mobile, 3-column for desktop after a short delay to override any conflicting styles
      function forceLayout() {
        const singleChoiceContainers = document.querySelectorAll('.tc.wf.fg.survey-single-choice, .survey-single-choice');
        singleChoiceContainers.forEach(container => {
          // Let CSS handle the layout - don't override with JavaScript
          // Just ensure basic properties are set
          container.style.display = 'grid';
          container.style.flexDirection = 'unset';
          container.style.flexWrap = 'unset';
          container.style.width = '100%';
          container.style.maxWidth = '100%';
        });
      }
      
      // Apply layout immediately and on resize
      setTimeout(forceLayout, 100);
      window.addEventListener('resize', forceLayout);

      function submitSurvey() {
        saveCurrentAnswer();
        
        const fd = new FormData();
        if (s.survey_id) fd.append('survey_id', s.survey_id);
        
        // Convert surveyAnswers to FormData
        Object.keys(surveyAnswers).forEach(key => {
          const value = surveyAnswers[key];
          if (Array.isArray(value)) {
            value.forEach(v => fd.append(key + '[]', v));
          } else {
            fd.append(key, value);
          }
        });

        fetch('api/surveys/submit_response.php', { method: 'POST', body: fd })
          .then(r => r.json())
          .then(data => {
            if (data.success){
              showEnhancedSuccessMessage();
              // Hide the form and show success message
              wizardContainer.style.display = 'none';
            } else {
              let details = '';
              if (data.data && data.data.errors){
                details = '<br><ul style="margin-top:0.5rem; padding-left:1.5rem;">' + data.data.errors.map(e=>`<li>${e}</li>`).join('') + '</ul>';
              }
              showMessage((data.message || 'Submission failed.') + details, false);
            }
          })
          .catch(err => {
            console.error(err);
            showMessage('An error occurred while submitting your survey.', false);
          });
      }

      // Wizard form is complete - no additional event listeners needed

      surveyContainer.innerHTML = '';
      surveyContainer.appendChild(form);
    }

    fetchSurvey()
      .then(data => {
        if (data && data.success){
          renderSurvey(data.data);
        } else {
          surveyContainer.innerHTML = '<p>Unable to load survey.</p>';
        }
      })
      .catch(err => {
        console.error(err);
        surveyContainer.innerHTML = '<p>Unable to load survey.</p>';
      });
  });
})();

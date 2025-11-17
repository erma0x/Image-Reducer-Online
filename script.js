// Image Squeeze - JavaScript
(function() {
    'use strict';
    
    // Elementi DOM
    const fileUploadArea = document.getElementById('file-upload-area');
    const fileInput = document.getElementById('file-input');
    const previewContainer = document.getElementById('preview-container');
    const previewImage = document.getElementById('preview-image');
    const progressBar = document.getElementById('progressBar');
    const qualityInput = document.getElementById('quality');
    const alertDiv = document.querySelector('.alert');
    
    // Inizializza l'applicazione quando il DOM è caricato
    function init() {
        setupFileUpload();
        setupQualitySlider();
    }
    
    // Configurazione upload file
    function setupFileUpload() {
        if (!fileUploadArea || !fileInput) return;
        
        // Click sull'area per aprire il file picker
        fileUploadArea.addEventListener('click', function(e) {
            if (e.target !== fileInput) {
                fileInput.click();
            }
        });
        
        // Gestione drag over
        fileUploadArea.addEventListener('dragover', function(event) {
            event.preventDefault();
            event.stopPropagation();
            fileUploadArea.classList.add('dragover');
        });
        
        // Gestione drag leave
        fileUploadArea.addEventListener('dragleave', function(event) {
            event.preventDefault();
            event.stopPropagation();
            fileUploadArea.classList.remove('dragover');
        });
        
        // Gestione drop
        fileUploadArea.addEventListener('drop', function(event) {
            event.preventDefault();
            event.stopPropagation();
            fileUploadArea.classList.remove('dragover');
            
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (isValidImageFile(file)) {
                    fileInput.files = event.dataTransfer.files;
                    displayPreview(file);
                } else {
                    alert('Per favore seleziona un file immagine valido (JPEG, PNG o GIF)');
                }
            }
        });
        
        // Gestione selezione file
        fileInput.addEventListener('change', function() {
            const file = fileInput.files[0];
            if (file) {
                // Nascondi alert precedenti
                if (alertDiv) {
                    alertDiv.style.display = 'none';
                }
                
                if (isValidImageFile(file)) {
                    displayPreview(file);
                } else {
                    alert('Per favore seleziona un file immagine valido (JPEG, PNG o GIF)');
                    fileInput.value = '';
                }
            }
        });
    }
    
    // Verifica se il file è un'immagine valida
    function isValidImageFile(file) {
        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        return validTypes.includes(file.type);
    }
    
    // Mostra anteprima dell'immagine
    function displayPreview(file) {
        if (!file || !previewContainer || !previewImage) return;
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
            
            // Animazione fade in
            previewContainer.style.opacity = '0';
            setTimeout(function() {
                previewContainer.style.transition = 'opacity 0.3s ease';
                previewContainer.style.opacity = '1';
            }, 10);
        };
        
        reader.onerror = function() {
            alert('Errore nella lettura del file');
        };
        
        reader.readAsDataURL(file);
    }
    
    // Configurazione slider qualità
    function setupQualitySlider() {
        if (!qualityInput || !progressBar) return;
        
        qualityInput.addEventListener('input', function() {
            const value = qualityInput.value;
            updateProgressBar(value);
        });
        
        // Inizializza il valore
        updateProgressBar(qualityInput.value);
    }
    
    // Aggiorna la barra di progresso
    function updateProgressBar(value) {
        if (!progressBar) return;
        
        progressBar.style.width = value + '%';
        progressBar.setAttribute('aria-valuenow', value);
        progressBar.textContent = value + '%';
        
        // Cambia colore in base al valore
        if (value < 50) {
            progressBar.style.backgroundColor = '#dc3545'; // Rosso
        } else if (value < 75) {
            progressBar.style.backgroundColor = '#ffc107'; // Giallo
        } else {
            progressBar.style.backgroundColor = '#28a745'; // Verde
        }
    }
    
    // Previeni comportamento di default per drag eventi su tutta la pagina
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function(eventName) {
        document.body.addEventListener(eventName, function(e) {
            e.preventDefault();
            e.stopPropagation();
        }, false);
    });
    
    // Inizializza quando il DOM è pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

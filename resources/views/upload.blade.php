<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CSV Upload System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.0/dist/axios.min.js"></script>
    <style>
        .drop-zone {
            border: 3px dashed #d1d5db;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .drop-zone.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
            transform: scale(1.02);
        }
        .drop-zone.file-selected {
            border-color: #10b981;
            background-color: #ecfdf5;
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-processing {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-failed {
            background-color: #fee2e2;
            color: #991b1b;
        }
        
        .progress-bar {
            transition: width 0.3s ease;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .notification {
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        /* Button Styles */
        .btn-primary {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            transform: scale(1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #4b5563;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            transform: scale(1);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background-color: #374151;
            transform: scale(1.05);
        }

        .btn-disabled {
            background-color: #9ca3af;
            color: #e5e7eb;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border: none;
            cursor: not-allowed;
            transform: none;
        }

        .btn-disabled:hover {
            background-color: #9ca3af;
            transform: none;
        }

        .btn-refresh {
            background-color: #6b7280;
            color: white;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .btn-refresh:hover {
            background-color: #4b5563;
        }

        /* Custom checkbox */
        .custom-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 1rem;
            height: 1rem;
            border: 2px solid #d1d5db;
            border-radius: 0.25rem;
            background-color: white;
            cursor: pointer;
            position: relative;
        }

        .custom-checkbox:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .custom-checkbox:checked::after {
            content: "✓";
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 0.75rem;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">CSV Upload</h1>
            <p class="text-gray-600 text-lg">Upload and process your CSV files with Redis Queue</p>
        </div>
        
        <!-- Upload Section -->
        <div class="max-w-4xl mx-auto mb-12">
            <div 
                id="dropZone" 
                class="drop-zone rounded-2xl p-12 text-center cursor-pointer transition-all duration-300"
            >
                <input type="file" id="fileInput" class="hidden" accept=".csv,.txt">
                <div class="space-y-6">
                    <svg class="w-16 h-16 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    <div class="space-y-2">
                        <p class="text-2xl font-semibold text-gray-700">Select file or drag and drop</p>
                        <p class="text-gray-500">CSV files only (max 50MB)</p>
                        <p id="selectedFileName" class="text-green-600 font-medium text-lg hidden"></p>
                    </div>
                    <div class="space-x-4">
                        <button 
                            onclick="fileUploadManager.chooseFile()"
                            class="btn-secondary"
                        >
                            Choose File
                        </button>
                        <button 
                            id="uploadButton"
                            onclick="fileUploadManager.uploadSelectedFile()"
                            disabled
                            class="btn-disabled"
                        >
                            Upload File
                        </button>
                        <button 
                            id="cancelButton"
                            onclick="fileUploadManager.cancelSelection()"
                            class="btn-secondary hidden"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Upload Progress -->
            <div id="uploadProgress" class="hidden mt-6 bg-white rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-semibold text-gray-700" id="progressFileName">Uploading...</span>
                    <span class="text-sm text-gray-500" id="progressPercent">0%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div id="progressBar" class="progress-bar bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
                <div class="mt-2 text-sm text-gray-500" id="progressStatus">
                    Preparing upload...
                </div>
            </div>
        </div>

        <!-- Upload History -->
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Upload History</h2>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 text-sm text-gray-600 bg-green-50 px-3 py-2 rounded-lg border border-green-200">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span>Redis Queue Active</span>
                    </div>
                    <button 
                        onclick="fileUploadManager.loadUploads()" 
                        class="btn-refresh"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="autoRefresh" checked class="custom-checkbox">
                        <label for="autoRefresh" class="text-sm text-gray-600 cursor-pointer">Auto refresh</label>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">File Name</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Progress</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="uploadList" class="bg-white divide-y divide-gray-200">
                            <!-- Dynamic content -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Empty State -->
                <div id="emptyState" class="hidden text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg mb-2">No uploads yet</p>
                    <p class="text-gray-400">Upload your first CSV file to get started</p>
                </div>

                <!-- Loading State -->
                <div id="loadingState" class="hidden text-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="text-gray-500 mt-2">Loading upload history...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification Container -->
    <div id="notificationContainer" class="fixed top-4 right-4 space-y-2 z-50"></div>

    <script>
        class FileUploadManager {
            constructor() {
                this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                this.selectedFile = null;
                this.isUploading = false;
                this.autoRefresh = true;
                this.pollingInterval = null;
                this.hasActiveUploads = false;
                this.initializeEventListeners();
                this.loadUploads();
            }

            initializeEventListeners() {
                const dropZone = document.getElementById('dropZone');
                const fileInput = document.getElementById('fileInput');
                const autoRefreshCheckbox = document.getElementById('autoRefresh');

                // Drag and drop events
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, this.preventDefaults, false);
                });

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, this.highlight.bind(this), false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, this.unhighlight.bind(this), false);
                });

                dropZone.addEventListener('drop', this.handleDrop.bind(this), false);
                fileInput.addEventListener('change', this.handleFileSelect.bind(this), false);

                // Auto refresh toggle
                autoRefreshCheckbox.addEventListener('change', (e) => {
                    this.autoRefresh = e.target.checked;
                    this.toggleSmartPolling();
                });
            }

            toggleSmartPolling() {
                if (this.autoRefresh && this.hasActiveUploads && !this.pollingInterval) {
                    // Start polling only if there are active uploads
                    this.startPolling();
                } else if ((!this.autoRefresh || !this.hasActiveUploads) && this.pollingInterval) {
                    // Stop polling if auto-refresh is off or no active uploads
                    this.stopPolling();
                }
            }

            startPolling() {
                if (this.pollingInterval) return;
                
                this.pollingInterval = setInterval(() => {
                    this.loadUploads();
                }, 3000); // Refresh every 3 seconds
                
                console.log('Smart polling started - monitoring active uploads');
            }

            stopPolling() {
                if (this.pollingInterval) {
                    clearInterval(this.pollingInterval);
                    this.pollingInterval = null;
                    console.log('Smart polling stopped');
                }
            }

            checkActiveUploads(uploads) {
                // Check if there are any uploads that are still processing or pending
                const activeUploads = uploads.some(upload => 
                    upload.status === 'processing' || upload.status === 'pending'
                );
                
                this.hasActiveUploads = activeUploads;
                return activeUploads;
            }

            preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            highlight() {
                document.getElementById('dropZone').classList.add('dragover');
            }

            unhighlight() {
                document.getElementById('dropZone').classList.remove('dragover');
            }

            handleDrop(e) {
                const files = e.dataTransfer.files;
                this.handleFiles(files);
                this.unhighlight();
            }

            handleFileSelect(e) {
                const files = e.target.files;
                this.handleFiles(files);
            }

            chooseFile() {
                document.getElementById('fileInput').click();
            }

            handleFiles(files) {
                if (files.length === 0) return;
                
                const file = files[0];
                
                if (!file.name.toLowerCase().endsWith('.csv')) {
                    this.showNotification('Please select a CSV file', 'error');
                    return;
                }

                // Validate file size (50MB max)
                if (file.size > 50 * 1024 * 1024) {
                    this.showNotification('File size must be less than 10MB', 'error');
                    return;
                }

                this.selectedFile = file;
                this.updateFileSelectionUI(file.name, this.formatFileSize(file.size));
            }

            formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            updateFileSelectionUI(fileName, fileSize) {
                // Show selected file name
                const fileNameElement = document.getElementById('selectedFileName');
                fileNameElement.innerHTML = `Selected: <span class="font-bold">${fileName}</span> (${fileSize})`;
                fileNameElement.classList.remove('hidden');

                // Enable upload button and show cancel button
                const uploadButton = document.getElementById('uploadButton');
                const cancelButton = document.getElementById('cancelButton');
                
                uploadButton.disabled = false;
                uploadButton.className = 'btn-primary';
                cancelButton.classList.remove('hidden');

                // Update drop zone appearance
                const dropZone = document.getElementById('dropZone');
                dropZone.classList.add('file-selected');
            }

            cancelSelection() {
                this.resetFileSelection();
                this.showNotification('File selection cancelled', 'info');
            }

            async uploadSelectedFile() {
                if (!this.selectedFile) {
                    this.showNotification('Please select a file first', 'error');
                    return;
                }

                if (this.isUploading) {
                    this.showNotification('Upload already in progress', 'warning');
                    return;
                }

                this.isUploading = true;
                await this.uploadFile(this.selectedFile);
            }

            async uploadFile(file) {
                this.showUploadProgress(file.name);
                this.disableUploadButton();
                
                const formData = new FormData();
                formData.append('file', file);

                try {
                    const response = await axios.post('/api/upload', formData, {
                        headers: {
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Content-Type': 'multipart/form-data'
                        },
                        onUploadProgress: (progressEvent) => {
                            const percent = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                            this.updateUploadProgress(percent, 'Uploading to server...');
                        },
                        timeout: 60000 // 60 seconds timeout
                    });

                    if (response.data.success) {
                        this.updateUploadProgress(100, 'Upload completed! Processing in background...');
                        
                        // Start smart polling when new upload is added
                        this.hasActiveUploads = true;
                        this.toggleSmartPolling();
                        
                        // Show success and reset after delay
                        setTimeout(() => {
                            this.hideUploadProgress();
                            this.resetFileSelection();
                            this.loadUploads(); // Load once to show new upload
                            this.showNotification('File uploaded successfully! Processing in background...', 'success');
                            this.isUploading = false;
                        }, 1500);

                    } else {
                        throw new Error(response.data.message);
                    }
                } catch (error) {
                    this.hideUploadProgress();
                    this.enableUploadButton();
                    this.isUploading = false;
                    
                    let errorMessage = 'Upload failed';
                    if (error.response) {
                        errorMessage += ': ' + (error.response.data.message || error.response.statusText);
                    } else if (error.request) {
                        errorMessage += ': No response from server';
                    } else {
                        errorMessage += ': ' + error.message;
                    }
                    
                    this.showNotification(errorMessage, 'error');
                    console.error('Upload error:', error);
                }
            }

            disableUploadButton() {
                const uploadButton = document.getElementById('uploadButton');
                uploadButton.disabled = true;
                uploadButton.textContent = 'Uploading...';
                uploadButton.className = 'btn-disabled';
            }

            enableUploadButton() {
                const uploadButton = document.getElementById('uploadButton');
                uploadButton.disabled = false;
                uploadButton.textContent = 'Upload File';
                uploadButton.className = 'btn-primary';
            }

            resetFileSelection() {
                // Reset file input
                document.getElementById('fileInput').value = '';
                
                // Hide selected file name
                document.getElementById('selectedFileName').classList.add('hidden');
                
                // Reset buttons
                const uploadButton = document.getElementById('uploadButton');
                const cancelButton = document.getElementById('cancelButton');
                
                uploadButton.disabled = true;
                uploadButton.textContent = 'Upload File';
                uploadButton.className = 'btn-disabled';
                cancelButton.classList.add('hidden');
                
                // Reset drop zone appearance
                const dropZone = document.getElementById('dropZone');
                dropZone.classList.remove('file-selected', 'dragover');
                
                // Clear selected file
                this.selectedFile = null;
                this.isUploading = false;
            }

            showUploadProgress(fileName) {
                document.getElementById('progressFileName').textContent = fileName;
                document.getElementById('uploadProgress').classList.remove('hidden');
                this.updateUploadProgress(0, 'Preparing upload...');
            }

            hideUploadProgress() {
                document.getElementById('uploadProgress').classList.add('hidden');
            }

            updateUploadProgress(percent, message) {
                const progressBar = document.getElementById('progressBar');
                const progressPercent = document.getElementById('progressPercent');
                const progressStatus = document.getElementById('progressStatus');
                
                progressBar.style.width = percent + '%';
                progressPercent.textContent = percent + '%';
                progressStatus.textContent = message;
            }

            async loadUploads() {
                try {
                    this.showLoadingState();
                    
                    const response = await axios.get('/api/uploads', {
                        timeout: 10000 // 10 seconds timeout
                    });

                    this.hideLoadingState();
                    const hasActive = this.checkActiveUploads(response.data.data);
                    this.displayUploads(response.data.data);
                    
                    // Update polling based on active uploads
                    this.toggleSmartPolling();
                    
                } catch (error) {
                    this.hideLoadingState();
                    console.error('Error loading uploads:', error);
                    // Don't show notification for auto-refresh errors to avoid spam
                    if (!this.autoRefresh) {
                        this.showNotification('Failed to load upload history', 'error');
                    }
                }
            }

            showLoadingState() {
                const loadingState = document.getElementById('loadingState');
                const emptyState = document.getElementById('emptyState');
                const uploadList = document.getElementById('uploadList');
                
                if (uploadList.children.length === 0) {
                    loadingState.classList.remove('hidden');
                    emptyState.classList.add('hidden');
                }
            }

            hideLoadingState() {
                document.getElementById('loadingState').classList.add('hidden');
            }

            displayUploads(uploads) {
                const uploadList = document.getElementById('uploadList');
                const emptyState = document.getElementById('emptyState');

                if (uploads.length === 0) {
                    uploadList.innerHTML = '';
                    emptyState.classList.remove('hidden');
                    return;
                }

                emptyState.classList.add('hidden');
                
                uploadList.innerHTML = uploads.map(upload => `
                    <tr class="fade-in hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${upload.upload_time}</div>
                            <div class="text-sm text-gray-500">${upload.time_ago}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 font-medium">${upload.original_name}</div>
                            <div class="text-sm text-gray-500">${upload.filename}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="status-badge status-${upload.status}">
                                ${this.getStatusIcon(upload.status)}
                                ${upload.status.charAt(0).toUpperCase() + upload.status.slice(1)}
                            </span>
                            ${upload.error_message ? `
                                <div class="text-xs text-red-600 mt-1 truncate max-w-xs" title="${upload.error_message}">
                                    ${upload.error_message.substring(0, 50)}${upload.error_message.length > 50 ? '...' : ''}
                                </div>
                            ` : ''}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="w-32 bg-gray-200 rounded-full h-2.5">
                                    <div class="progress-bar h-2.5 rounded-full ${this.getProgressColor(upload.status)}" 
                                          style="width: ${upload.progress_percentage}%"></div>
                                </div>
                                <span class="text-sm text-gray-500 min-w-12">
                                    ${upload.processed_rows}/${upload.total_rows}
                                </span>
                            </div>
                            <div class="text-xs text-gray-400 mt-1">
                                ${upload.progress_percentage}% complete
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            ${upload.status === 'failed' ? `
                                <button onclick="fileUploadManager.showErrorDetails('${upload.original_name}', '${upload.error_message.replace(/'/g, "\\'")}')" 
                                        class="text-red-600 hover:text-red-800 transition-colors flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    Details
                                </button>
                            ` : upload.status === 'completed' ? `
                                <span class="text-green-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    Done
                                </span>
                            ` : upload.status === 'processing' ? `
                                <span class="text-blue-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Processing
                                </span>
                            ` : ''}
                        </td>
                    </tr>
                `).join('');
            }

            getStatusIcon(status) {
                const icons = {
                    pending: '⏳',
                    processing: '🔄',
                    completed: '✅',
                    failed: '❌'
                };
                return icons[status] || '📄';
            }

            getProgressColor(status) {
                const colors = {
                    pending: 'bg-yellow-500',
                    processing: 'bg-blue-500',
                    completed: 'bg-green-500',
                    failed: 'bg-red-500'
                };
                return colors[status] || 'bg-gray-500';
            }

            showErrorDetails(fileName, errorMessage) {
                this.showNotification(`Error in ${fileName}: ${errorMessage}`, 'error');
            }

            showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-500' : 
                               type === 'error' ? 'bg-red-500' : 
                               type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
                
                notification.className = `notification ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg max-w-sm`;
                notification.innerHTML = `
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="mr-2">${type === 'success' ? '✅' : type === 'error' ? '❌' : type === 'warning' ? '⚠️' : 'ℹ️'}</span>
                            <span class="text-sm">${message}</span>
                        </div>
                        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200 text-lg">
                            ×
                        </button>
                    </div>
                `;
                
                const container = document.getElementById('notificationContainer');
                container.appendChild(notification);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 5000);
            }
        }

        // Initialize the application when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            window.fileUploadManager = new FileUploadManager();
        });
    </script>
</body>
</html>
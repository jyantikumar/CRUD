<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$ff->story_title}}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#121212',
                        'panel-bg': '#1F1F1F',
                        'input-bg': '#2A2A2A',
                        'text-primary': '#E0E0E0',
                        'text-secondary': '#A0A0A0',
                        'border-dark': '#333333',
                        'input-border': '#444444',
                        'blue-accent': '#4A90E2',
                        'green-complete': '#5CB85C',
                        'yellow-ongoing': '#FFB347',
                        'red-hiatus': '#E25858',
                        'brown-ao3': '#8B4513',
                        'blue-twitter': '#1DA1F2',
                        'blue-reading': '#4A90E2',
                    },
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .status-complete { color: #5CB85C; }
        .status-ongoing { color: #FFB347; }
        .status-hiatus { color: #E25858; }
        .platform-ao3 { color: #8B4513; }
        .platform-twitter { color: #1DA1F2; }
        .progress-reading { color: #4A90E2; }
        .progress-notyet { color: #A0A0A0; }
        .progress-done { color: #5CB85C; }
        
        .input-style:focus {
            outline: none;
            border-color: #4A90E2;
            box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.5); 
        }

    </style>
    
</head>
<body class="flex justify-center items-start min-h-screen bg-[#121212] text-text-primary p-5">
    
    {{-- Success/Error Alert Container (for after redirect) --}}
    @if (session('success') || session('error'))
        <div id="alert-message" class="fixed top-5 right-5 z-[100] p-4 rounded-lg shadow-xl 
             {{ session('success') ? 'bg-green-complete/20 border border-green-complete' : 'bg-red-hiatus/20 border border-red-hiatus' }}">
            <p class="text-sm font-medium {{ session('success') ? 'text-green-complete' : 'text-red-hiatus' }}">
                {{ session('success') ?? session('error') }}
            </p>
        </div>
        <script>
            setTimeout(() => {
                const alert = document.getElementById('alert-message');
                if (alert) alert.style.display = 'none';
            }, 5000);
        </script>
    @endif

    <div class="container flex flex-col gap-5 w-full max-w-3xl">
        
        {{-- Header --}}
        <div class="header flex justify-between items-center mb-2">
            <h1 class="text-3xl font-semibold text-white">Story Details</h1>
            <a href="/ReadingList" class="back-btn bg-blue-accent text-white rounded-lg px-4 py-2 cursor-pointer text-sm font-medium transition-colors duration-300 hover:bg-[#3a7bc8] flex items-center gap-2 no-underline">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        
        {{-- Panel Container --}}
        <div class="panel-container flex flex-col gap-5 p-8 bg-panel-bg rounded-2xl shadow-xl shadow-black/50">
            
            {{-- Story Info (Unchanged) --}}
            <div class="story-info grid grid-cols-2 md:grid-cols-3 gap-5 pb-5 border-b border-border-dark sm:grid-cols-2 max-sm:grid-cols-1">
                
                <div class="info-item flex flex-col gap-1">
                    <div class="info-label text-sm text-text-secondary">Title</div>
                    <div class="info-value text-base font-medium text-white">{{strtoupper($ff->story_title)}}</div>
                </div>
                <div class="info-item flex flex-col gap-1">
                    <div class="info-label text-sm text-text-secondary">Duo</div>
                    <div class="info-value text-base font-medium">{{strtoupper($ff->story_duo)}}</div>
                </div>
                <div class="info-item flex flex-col gap-1">
                    <div class="info-label text-sm text-text-secondary">Status</div>
                    <div class="info-value text-base font-medium status-{{$ff->story_status}}">
                        {{$ff->story_status}}
                    </div>
                </div>
                <div class="info-item flex flex-col gap-1">
                    <div class="info-label text-sm text-text-secondary">Platform</div>
                    <div class="info-value text-base font-medium platform-{{$ff->story_platform}}">{{$ff->story_platform}}</div>
                </div>
                <div class="info-item flex flex-col gap-1">
                    <div class="info-label text-sm text-text-secondary">Reading Progress</div>
                    <div class="info-value text-base font-medium progress-{{$ff->story_readingProgress}}">{{$ff->story_readingProgress}}</div>
                </div>
            </div>
            
            {{-- Plot Section (Unchanged) --}}
            <div class="plot-section flex flex-col gap-4">
                <div class="section-title text-xl font-semibold text-white">Plot</div>
                <div class="plot-text leading-relaxed text-base text-[#CCCCCC] bg-input-bg p-5 rounded-lg border-l-4 border-blue-accent">
                    {{$ff->story_plot}}
                </div>
            </div>
            
            {{-- Links Section (Unchanged) --}}
            <div class="links-section flex flex-col gap-4">
                <div class="section-title text-xl font-semibold text-white">Links</div>
                
                <div class="link-item flex flex-col gap-2">
                    <div class="info-label text-sm text-text-secondary">Story Link</div>
                    <div class="link-display flex items-center gap-3 p-3 bg-input-bg rounded-lg border border-input-border">
                        <span class="link-icon text-lg"><i class="fas fa-book"></i></span>
                        <a id="story-url-display" href="{{$ff->story_url}}" class="link-url text-blue-accent no-underline flex-1 overflow-hidden truncate hover:underline" target="_blank">{{$ff->story_url}}</a>
                    </div>
                </div>
                
                <div class="link-item flex flex-col gap-2">
                    <div class="info-label text-sm text-text-secondary">Last Read Chapter</div>
                    <div class="link-display flex items-center gap-3 p-3 bg-input-bg rounded-lg border border-input-border">
                        <span class="link-icon text-lg"><i class="fas fa-bookmark"></i></span>
                        <a id="prev-url-display" href="{{$ff->story_prevUrl}}" class="link-url text-blue-accent no-underline flex-1 overflow-hidden truncate hover:underline" target="_blank">
                            {{$ff->story_prevUrl ? $ff->story_prevUrl : 'No chapter link set'}}
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- Action Buttons --}}
            <div class="action-buttons flex gap-4 mt-2 max-w-full flex-wrap sm:flex-nowrap">
                <a href="{{$ff->story_url}}" class="action-btn primary bg-blue-accent text-white rounded-lg px-5 py-3 cursor-pointer text-base font-medium transition-all duration-300 hover:bg-[#3a7bc8] hover:translate-y-[-2px] flex items-center gap-2 no-underline flex-1 min-w-[120px] justify-center" target="_blank"><i class="fas fa-book-open"></i> Read</a>
                
                @if($ff->story_prevUrl)
                <a href="{{$ff->story_prevUrl}}" class="action-btn secondary bg-[#555555] text-white rounded-lg px-5 py-3 cursor-pointer text-base font-medium transition-all duration-300 hover:bg-[#666666] hover:translate-y-[-2px] flex items-center gap-2 no-underline flex-1 min-w-[120px] justify-center" target="_blank"><i class="fas fa-forward"></i> Continue</a>
                @else
                <button class="action-btn secondary bg-[#555555] text-white rounded-lg px-5 py-3 cursor-pointer text-base font-medium opacity-50 flex items-center gap-2 no-underline flex-1 min-w-[120px] justify-center" disabled><i class="fas fa-forward"></i> No Chapter Link</button>
                @endif
                
                <button onclick="openLinkUpdateModal()" class="action-btn update bg-yellow-ongoing text-[#121212] rounded-lg px-5 py-3 cursor-pointer text-base font-medium transition-all duration-300 hover:bg-[#e6a23e] hover:translate-y-[-2px] flex items-center gap-2 flex-1 min-w-[120px] justify-center"><i class="fas fa-pen-to-square"></i> Update Links</button>
            </div>
        </div>
    </div>

    {{-- Link Update Modal --}}
    <div id="linkUpdateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-panel-bg rounded-2xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto p-6">
            <h3 class="text-xl font-semibold text-white mb-4 border-b border-border-dark pb-3">Update Links Only 🔗</h3>
            
            {{-- CRITICAL CHANGE: Use the specific link update route and PATCH method --}}
            <form id="linkUpdateForm" method="POST" action="{{ route('story.update.links', ['id' => $ff->id]) }}" class="flex flex-col gap-4">
                @csrf
                @method('PATCH')

                <div class="form-group flex flex-col gap-2">
                    <label for="update-story-url" class="text-sm font-medium text-gray-300">Story Link</label>
                    <input type="url" id="update-story-url" name="story_url" required 
                           class="input-style bg-input-bg text-text-primary border border-input-border rounded-lg p-3 text-base"
                           placeholder="e.g., https://archiveofourown.org/works/123456"
                           value="{{ old('story_url', $ff->story_url) }}">
                    @error('story_url')
                        <div class="text-red-hiatus text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group flex flex-col gap-2">
                    <label for="update-prev-url" class="text-sm font-medium text-gray-300">Last Read Chapter Link</label>
                    <input type="url" id="update-prev-url" name="story_prevUrl" 
                           class="input-style bg-input-bg text-text-primary border border-input-border rounded-lg p-3 text-base"
                           placeholder="Leave blank if starting or done."
                           value="{{ old('story_prevUrl', $ff->story_prevUrl) }}">
                    @error('story_prevUrl')
                        <div class="text-red-hiatus text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- The general error display remains useful if non-field errors occur --}}
                @if ($errors->any())
                    <div class="bg-red-900/20 border border-red-hiatus rounded-lg p-3">
                        <ul class="text-sm text-red-hiatus">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" id="cancelLinkUpdate" class="bg-gray-600 text-white rounded-lg px-4 py-2 hover:bg-gray-700 transition-colors">Cancel</button>
                    <button type="submit" class="bg-blue-accent text-white rounded-lg px-4 py-2 hover:bg-blue-600 transition-colors">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        
        // This is a dynamic route assignment, but since we are using route() in the action attribute,
        // we can simplify the openLinkUpdateModal function and remove the need for linkRouteTemplate
        // const linkRouteTemplate = "{{ route('story.update.links', ['id' => 'TEMP_ID']) }}"; 

        /**
         * Opens the link update modal and populates the inputs.
         * The form action is now set directly in the HTML using route('story.update.links').
         */
        function openLinkUpdateModal() {
            const modal = document.getElementById('linkUpdateModal');
            
            // Populate form fields with current data
            // We use $ff->property directly here to ensure clean data when opening the modal
            document.getElementById('update-story-url').value = '{{ $ff->story_url }}';
            document.getElementById('update-prev-url').value = '{{ $ff->story_prevUrl }}';
            
            // Show the modal
            modal.classList.remove('hidden');
        }

        // Close modal functions
        document.getElementById('cancelLinkUpdate').addEventListener('click', function() {
            document.getElementById('linkUpdateModal').classList.add('hidden');
        });

        // Close modal when clicking outside
        document.getElementById('linkUpdateModal').addEventListener('click', function(e) {
            if (e.target === this) {
                document.getElementById('linkUpdateModal').classList.add('hidden');
            }
        });

        // Check if modal should be open on page load (if there are validation errors after submission)
        document.addEventListener('DOMContentLoaded', function() {
             @if ($errors->any())
                 // Only show the modal if the errors originated from this form.
                 // We can't perfectly tell, but usually, if there are errors, we show the form again.
                 document.getElementById('linkUpdateModal').classList.remove('hidden');
             @endif
        });
    </script>
</body>
</html>
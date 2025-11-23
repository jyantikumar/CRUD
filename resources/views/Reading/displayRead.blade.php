<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Fanfiction Reading List (Tailwind)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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
                        'blue-reading': '#4A90E2',
                    },
                }
            }
        }
    </script>
    <style>
        select, input, textarea {
             transition: border-color 0.3s ease;
        }

        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #4A90E2; /* blue-accent */
            box-shadow: 0 0 0 2px rgba(74, 144, 226, 0.5); /* A subtle focus ring */
        }
    </style>
</head>
<body class="flex justify-center items-start min-h-screen bg-dark-bg text-text-primary p-5">
    <div class="container flex flex-col gap-5 w-full max-w-6xl">
        
        <div class="text-center mb-2">
            <h1 class="text-3xl font-semibold mb-2 text-white">Fanfiction Reading List 📖</h1>
            <p class="text-base text-text-secondary">Track your favorite fanfictions and reading progress</p>
        </div>
        
        <div class="panel-container flex flex-col gap-5 p-8 bg-panel-bg rounded-2xl shadow-2xl">
            
            {{-- --- FILTER SECTION --- --}}
            <div class="filter-section flex flex-wrap gap-4 pb-5 border-b border-border-dark">
                
                <div class="filter-group flex flex-col gap-2 flex-1 min-w-[200px]">
                    <label for="fandom-filter" class="text-sm font-medium text-gray-300">Duos</label>
                    <select id="fandom-filter" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        <option value="all">All</option>
                        <option value="JHOAIAH">JhoAiah</option>
                        <option value="JHOLOI">Jholoi</option>
                        <option value="JHOMIKHA">Jhomikha</option>
                        <option value="MIKHCEY">Mikhcey</option>
                        <option value="MACOLET">MaColet</option>
                    </select>
                </div>
                
                <div class="filter-group flex flex-col gap-2 flex-1 min-w-[200px]">
                    <label for="status-filter" class="text-sm font-medium text-gray-300">Status</label>
                    <select id="status-filter" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        <option value="all">All Statuses</option>
                        <option value="COMPLETE">Complete</option>
                        <option value="ONGOING">Ongoing</option>
                        <option value="HIATUS">Hiatus</option>
                    </select>
                </div>
                
                <div class="filter-group flex flex-col gap-2 flex-1 min-w-[200px]">
                    <label for="platform-filter" class="text-sm font-medium text-gray-300">Platform</label>
                    <select id="platform-filter" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        <option value="all">All Platforms</option>
                        <option value="AO3">AO3</option>
                        <option value="TWITTER">Twitter</option>
                    </select>
                </div>
                
                <div class="filter-group flex flex-col gap-2 flex-1 min-w-[200px]">
                    <label for="progress-filter" class="text-sm font-medium text-gray-300">Reading Progress</label>
                    <select id="progress-filter" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        <option value="all">All Progress</option>
                        <option value="READING">Reading</option>
                        <option value="NOTYET">Not Yet</option>
                        <option value="DONE">Done</option>
                    </select>
                </div>
                
                <div class="filter-group flex flex-col gap-2 flex-1 min-w-[200px]">
                    <label for="search" class="text-sm font-medium text-gray-300">Search</label>
                    <input type="text" id="search" placeholder="Search by title, author, or plot..." class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                </div>
            </div>
            
            {{-- --- STORIES TABLE --- --}}
            <div class="overflow-x-auto rounded-xl border border-border-dark">
                <table class="w-full border-collapse">
                    <thead>
                        <tr>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Title</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Duo</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Status</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Platform</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Reading Progress</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Story Link</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border">Last Read Chapter</th>
                            <th class="bg-input-bg text-white text-left p-4 font-semibold border-b border-input-border w-48">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="stories-table-body">
                        @foreach ($stories as $story)
                        <tr class="story-row hover:bg-gray-800/50 transition-colors duration-200" 
                            data-story-id="{{ $story->id }}"
                            data-title="{{ $story->story_title }}"
                            data-duo="{{ $story->story_duo }}"
                            data-status="{{ strtoupper($story->story_status) }}"
                            data-platform="{{ strtoupper($story->story_platform) }}"
                            data-url="{{ $story->story_url }}"
                            data-prevurl="{{ $story->story_prevUrl }}"
                            data-progress="{{ strtoupper($story->story_readingProgress) }}"
                            data-plot="{{ $story->story_plot }}"
                            data-search="{{ strtoupper($story->story_title) }} {{ strtoupper($story->story_duo) }}">
                            
                            {{-- Title --}}
                            <td class="p-4 border-b border-border-dark align-top">
                            <a href="{{ route('story.show', ['id' => $story->id]) }}" class="text-blue-accent font-medium hover:underline cursor-pointer transition-colors duration-200">{{ $story->story_title }}</a>
                            </td>
                            
                            {{-- Duo --}}
                            <td class="p-4 border-b border-border-dark align-top">{{ strtoupper($story->story_duo )}}</td>
                            
                            {{-- Status --}}
                            <td class="p-4 border-b border-border-dark align-top">
                                <span class="@if(strtoupper($story->story_status) == 'COMPLETE') text-green-complete @elseif(strtoupper($story->story_status) == 'ONGOING') text-yellow-ongoing @else text-red-hiatus @endif font-medium">
                                    {{strtoupper( $story->story_status) }}
                                </span>
                            </td>
                            
                            {{-- Platform --}}
                            <td class="p-4 border-b border-border-dark align-top">
                                <span class="@if(strtoupper($story->story_platform) == 'AO3') text-brown-ao3 @else text-blue-twitter @endif font-medium">
                                    {{strtoupper( $story->story_platform )}}
                                </span>
                            </td>
                            
                            {{-- Reading Progress --}}
                            <td class="p-4 border-b border-border-dark align-top">
                                <span class="@if(strtoupper($story->story_readingProgress) == 'READING') text-blue-reading @elseif(strtoupper($story->story_readingProgress) == 'DONE') text-green-complete @else text-text-secondary @endif font-medium">
                                    {{strtoupper( $story->story_readingProgress) }}
                                </span>
                            </td>
                            
                            {{-- Story Link --}}
                            <td class="p-4 border-b border-border-dark align-top">
                                <a href="{{ $story->story_url }}" target="_blank" class="text-blue-accent hover:underline">
                                    <i class="fas fa-external-link-alt mr-1"></i> Read
                                </a>
                            </td>
                            
                            {{-- Last Read Chapter --}}
                            <td class="p-4 border-b border-border-dark align-top">
                                @if ($story->story_prevUrl)
                                    <a href="{{ $story->story_prevUrl }}" target="_blank" class="text-blue-accent hover:underline">
                                        <i class="fas fa-bookmark mr-1"></i> Continue
                                    </a>
                                @else
                                    N/A
                                @endif
                            </td>
                            
                            {{-- Actions --}}
                            <td class="p-4 border-b border-border-dark align-top relative">
                                <button class="text-text-secondary hover:text-white p-2 rounded-full transition-colors duration-200" onclick="toggleDropdown(this)">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                                <div class="absolute right-2 top-0 mt-8 w-40 bg-input-bg border border-input-border rounded-lg shadow-xl hidden z-10" data-dropdown-content>
                                    <button type="button" class="action-btn edit w-full text-left px-3 py-2 text-sm text-yellow-ongoing hover:bg-gray-700/50">
                                        <i class="fas fa-edit mr-2"></i> Edit
                                    </button>
                                   
                                    <button type="button" class="action-btn delete w-full text-left px-3 py-2 text-sm text-red-hiatus hover:bg-gray-700/50">
                                        <i class="fas fa-trash mr-2"></i> Delete
                                    </button>
                                </div>
                            </td>

                        </tr>
                        @endforeach
                        {{-- End loop --}}
                    </tbody>
                </table>
                <div id="no-results" class="no-results hidden text-center p-8 text-text-secondary italic">
                    No stories found matching your filters.
                </div>
            </div>
            
            {{-- --- ADD NEW STORY FORM (Your existing POST form) --- --}}
            <div class="add-story-section flex flex-col gap-4 mt-5 pt-5 border-t border-border-dark">
                <h3 class="text-xl font-semibold text-white">Add New Fanfiction ✨</h3>
                
                <form action="/newStory" method="POST" class="flex flex-col gap-5">
                    @csrf 
                    <div class="form-row flex flex-wrap gap-4">
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-title" class="text-sm font-medium text-gray-300">Title</label>
                            <input type="text" id="new-title" name="new-title" placeholder="Story Title" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        </div>
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-fandom" class="text-sm font-medium text-gray-300">Fandom/Duo</label>
                            <select id="new-fandom" name="new-duo" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                                <option value="JhoAiah">JhoAiah</option>
                                <option value="Jholoi">Jholoi</option>
                                <option value="JhoMikha">JhoMikha</option>
                                <option value="MikhCey">MikhCey</option>
                                <option value="MaColet">MaColet</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-status" class="text-sm font-medium text-gray-300">Status</label>
                            <select id="new-status" name="new-status" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                                <option value="ongoing">Ongoing</option>
                                <option value="complete">Complete</option>
                                <option value="hiatus">Hiatus</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row flex flex-wrap gap-4">
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-platform" class="text-sm font-medium text-gray-300">Platform</label>
                            <select id="new-platform" name="new-platform" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                                <option value="AO3">AO3</option>
                                <option value="TWITTER">Twitter</option>
                            </select>
                        </div>
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-story-link" class="text-sm font-medium text-gray-300">Story Link</label>
                            <input type="url" id="new-story-link" name="new-url" placeholder="https://..." required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        </div>
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                            <label for="new-last-chapter" class="text-sm font-medium text-gray-300">Last Read Chapter Link</label>
                            <input type="url" id="new-last-chapter" name="new-last-chapter" placeholder="https://..." class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                        </div>
                    </div>
                    
                    <div class="form-row flex flex-wrap gap-4">
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px] max-w-xs">
                            <label for="new-progress" class="text-sm font-medium text-gray-300">Reading Progress</label>
                            <select id="new-progress" name="new-progress" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                                <option value="NOTYET">Not yet</option>
                                <option value="READING">Reading</option>
                                <option value="DONE">Done</option>
                            </select>
                        </div>
                        
                        <div class="form-group flex flex-col gap-2 flex-1 min-w-full">
                            <label for="new-plot" class="text-sm font-medium text-gray-300">Plot Summary</label>
                            <textarea id="new-plot" name="new-plot" placeholder="Brief summary of the story's plot..." class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm resize-y min-h-[80px]"></textarea>
                        </div>
                    </div>
                    
                    <button type="submit" name="newStory" class="btn-primary bg-blue-accent text-white border-none rounded-lg px-5 py-3 cursor-pointer text-base font-medium transition-colors duration-300 self-start flex items-center gap-2 hover:bg-blue-600">
                        <i class="fas fa-plus"></i> Add Story
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    {{-- --- DYNAMIC EDIT MODAL (REVISED NAMES HERE) --- --}}
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-panel-bg rounded-2xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto p-6">
            <h3 class="text-xl font-semibold text-white mb-4 border-b border-border-dark pb-3">Edit Fanfiction ✏️</h3>
            
            <form id="editForm" method="POST" action="" class="flex flex-col gap-4">
                @csrf
                {{-- Method spoofing for PUT request --}}
                @method('PUT') 

                <div class="form-row flex flex-wrap gap-4">
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-title" class="text-sm font-medium text-gray-300">Title</label>
                        {{-- **CHANGED name** from new-title to story_title --}}
                        <input type="text" id="edit-title" name="story_title" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                    </div>
                    
                    {{-- DUO (SELECT) --}}
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-duo" class="text-sm font-medium text-gray-300">Duo</label>
                        {{-- **CHANGED name** from new-duo to story_duo --}}
                        <select id="edit-duo" name="story_duo" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                            <option value="JhoAiah">JhoAiah</option>
                            <option value="Jholoi">Jholoi</option>
                            <option value="JhoMikha">JhoMikha</option>
                            <option value="MikhCey">MikhCey</option>
                            <option value="MaColet">MaColet</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    {{-- STATUS (SELECT) --}}
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-status" class="text-sm font-medium text-gray-300">Status</label>
                        {{-- **CHANGED name** from new-status to story_status --}}
                        <select id="edit-status" name="story_status" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                            <option value="ONGOING">Ongoing</option>
                            <option value="COMPLETE">Complete</option>
                            <option value="HIATUS">Hiatus</option>
                        </select>
                    </div>
                </div>

                <div class="form-row flex flex-wrap gap-4">
                    {{-- PLATFORM (SELECT) --}}
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-platform" class="text-sm font-medium text-gray-300">Platform</label>
                        {{-- **CHANGED name** from new-platform to story_platform --}}
                        <select id="edit-platform" name="story_platform" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                            <option value="AO3">AO3</option>
                            <option value="TWITTER">Twitter</option>
                        </select>
                    </div>

                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-url" class="text-sm font-medium text-gray-300">Story Link</label>
                        {{-- **CHANGED name** from new-url to story_url --}}
                        <input type="url" id="edit-url" name="story_url" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                    </div>
                    
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px]">
                        <label for="edit-last-chapter" class="text-sm font-medium text-gray-300">Last Read Chapter Link</label>
                        {{-- **CHANGED name** from new-last-chapter to story_prevUrl --}}
                        <input type="url" id="edit-last-chapter" name="story_prevUrl" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                    </div>
                </div>

                <div class="form-row flex flex-wrap gap-4">
                    {{-- READING PROGRESS (SELECT) --}}
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-[200px] max-w-xs">
                        <label for="edit-progress" class="text-sm font-medium text-gray-300">Reading Progress</label>
                        {{-- **CHANGED name** from new-progress to story_readingProgress --}}
                        <select id="edit-progress" name="story_readingProgress" class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm">
                            <option value="NOTYET">Not yet</option>
                            <option value="READING">Reading</option>
                            <option value="DONE">Done</option>
                        </select>
                    </div>
                    
                    <div class="form-group flex flex-col gap-2 flex-1 min-w-full">
                        <label for="edit-plot" class="text-sm font-medium text-gray-300">Plot Summary</label>
                        {{-- **CHANGED name** from new-plot to story_plot --}}
                        <textarea id="edit-plot" name="story_plot" required class="bg-input-bg text-text-primary border border-input-border rounded-lg p-2 text-sm resize-y min-h-[80px]"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" id="cancelEdit" class="bg-gray-600 text-white rounded-lg px-4 py-2 hover:bg-gray-700">Cancel</button>
                    <button type="submit" class="bg-blue-accent text-white rounded-lg px-4 py-2 hover:bg-blue-600">Update Story Details</button>
                </div>
            </form>
        </div>
    </div>

    {{-- --- JAVASCRIPT --- (No changes needed here as it uses data-attributes for population) --}}
    <script>
        // Minimal JavaScript to handle the dropdown toggle
        function toggleDropdown(button) {
            const dropdown = button.nextElementSibling;
            
            // Close all other open dropdowns
            document.querySelectorAll('[data-dropdown-content]').forEach(d => {
                if (d !== dropdown) {
                    d.classList.add('hidden');
                }
            });
            
            dropdown.classList.toggle('hidden');
        }

        // --- FILTER LOGIC (Unchanged) ---
        const storyRows = document.querySelectorAll('.story-row');
        const noResults = document.getElementById('no-results');
        const fandomFilter = document.getElementById('fandom-filter');
        const statusFilter = document.getElementById('status-filter');
        const platformFilter = document.getElementById('platform-filter');
        const progressFilter = document.getElementById('progress-filter');
        const searchInput = document.getElementById('search');

        function filterStories() {
            const fandomValue = fandomFilter.value;
            const statusValue = statusFilter.value;
            const platformValue = platformFilter.value;
            const progressValue = progressFilter.value;
            const searchValue = searchInput.value.toUpperCase(); 
            
            let visibleCount = 0;
            
            storyRows.forEach(row => {
                const rowFandom = row.getAttribute('data-duo'); // Corrected to data-duo
                const rowStatus = row.getAttribute('data-status');
                const rowPlatform = row.getAttribute('data-platform');
                const rowProgress = row.getAttribute('data-progress');
                const rowSearch = row.getAttribute('data-search');
                
                let shouldShow = true;
                
                if (fandomValue !== 'all' && rowFandom !== fandomValue) { shouldShow = false; }
                if (shouldShow && statusValue !== 'all' && rowStatus !== statusValue) { shouldShow = false; }
                if (shouldShow && platformValue !== 'all' && rowPlatform !== platformValue) { shouldShow = false; }
                if (shouldShow && progressValue !== 'all' && rowProgress !== progressValue) { shouldShow = false; }
                if (shouldShow && searchValue && !rowSearch.includes(searchValue)) { shouldShow = false; }
                
                if (shouldShow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
                noResults.style.display = 'block';
            } else {
                noResults.classList.add('hidden');
                noResults.style.display = 'none';
            }
        }

        // Event Listeners for filters
        fandomFilter.addEventListener('change', filterStories);
        statusFilter.addEventListener('change', filterStories);
        platformFilter.addEventListener('change', filterStories);
        progressFilter.addEventListener('change', filterStories);
        searchInput.addEventListener('input', filterStories);

        // --- MODAL & EDIT LOGIC (The corrected part) ---
        
        // This is a placeholder path for your 'story.update' route. 
        const routeTemplate = "{{ route('story.update', ['id' => 'TEMP_ID']) }}"; 

        document.querySelectorAll('.action-btn.edit').forEach(button => {
            button.addEventListener('click', function() {
                // Find the closest table row to get the story data
                const storyRow = this.closest('tr');
                const id = storyRow.getAttribute('data-story-id');

                // Close dropdown immediately
                this.closest('[data-dropdown-content]').classList.add('hidden');
                
                // 1. SET DYNAMIC FORM ACTION
                const updateRoute = routeTemplate.replace('TEMP_ID', id);
                document.getElementById('editForm').setAttribute('action', updateRoute);
                
                // 2. POPULATE FORM FIELDS (Uses data attributes which are correct)
                document.getElementById('edit-title').value = storyRow.getAttribute('data-title');
                document.getElementById('edit-duo').value = storyRow.getAttribute('data-duo'); 
                document.getElementById('edit-status').value = storyRow.getAttribute('data-status'); 
                document.getElementById('edit-platform').value = storyRow.getAttribute('data-platform'); 
                document.getElementById('edit-url').value = storyRow.getAttribute('data-url');
                document.getElementById('edit-last-chapter').value = storyRow.getAttribute('data-prevurl');
                document.getElementById('edit-progress').value = storyRow.getAttribute('data-progress'); 
                document.getElementById('edit-plot').value = storyRow.getAttribute('data-plot'); 
                
                // 3. SHOW MODAL
                document.getElementById('editModal').classList.remove('hidden');
            });
        });

        // Close modal functions
        document.getElementById('cancelEdit').addEventListener('click', function() {
            document.getElementById('editModal').classList.add('hidden');
        });

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                document.getElementById('editModal').classList.add('hidden');
            }
        });


        // Initial filter check on page load
        filterStories();
    </script>
</body>
</html>
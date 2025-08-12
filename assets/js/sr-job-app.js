class SmartRecruitersApp {
    constructor(containerId) {
        this.container = document.getElementById(containerId);

        const dataset = this.container.dataset;
        this.companyId = dataset.companyId || 'GreencrossPetWellnessCompany';
        this.apiUrl = `https://api.smartrecruiters.com/v1/companies/${this.companyId}/postings`;

        this.showRemote = dataset.showRemote === '1';
        this.showJobAlert = dataset.showJobAlert === '1';
        this.showRegion = dataset.showRegion === '1';
        this.showCity = dataset.showCity === '1';
        // this.showLocation = dataset.showLocation === '1';
        this.showLocation = '0';
        this.showDepartment = dataset.showDepartment === '1';
        this.showCustomFields = dataset.showCustomFields === '1';
        this.allowedCustomFields = dataset.customFields
            ? dataset.customFields.split(',').map(id => id.trim())
            : null;

        this.labelRegion = dataset.labelRegion || 'Region';
        this.labelCity = dataset.labelCity || 'City';
        // this.labelLocation = dataset.labelLocation || 'Location';
        this.labelLocation = '0';
        this.labelDepartment = dataset.labelDepartment || 'Department';
        this.labelRemote = dataset.labelRemote || 'Employees can work remotely';
        this.rowClickable = dataset.rowClickable;



        this.filters = {
            region: '',
            city: '',
            fullLocation: '',
            q: '',
            locationType: 'ANY',
            department: '',
        };
        this.customFieldFilters = {};
        this.currentPage = 1;
        this.totalFound = 0;
        this.limit = 100;

        this.uniqueRegions = new Set();
        this.uniqueCities = new Set();
        this.uniqueLocations = new Set();
        this.uniqueDepartments = new Map();
        this.customFields = new Map();

        let customLabels = {};

        try {
            const labelsAttr = dataset.customLabels;
            if (labelsAttr) {
                customLabels = JSON.parse(labelsAttr);
            }
        } catch (e) {
            console.warn('Invalid custom_labels JSON in shortcode');
        }
        this.customFieldLabels = {
            ...this.customFieldLabels,
            ...customLabels
        };

        this.init();
    }

    async init() {
        await this.fetchInitialPostings();
        this.renderFilters();
        this.addFilterEvents();
        this.renderPostings();
    }

    async fetchInitialPostings() {
        const url = `${this.apiUrl}?limit=100&offset=0&destination=PUBLIC&country=au`;
        try {
            const res = await fetch(url);
            const data = await res.json();
            const postings = data.content;
            this.totalFound = data.totalFound;

            postings.forEach(post => {
                const loc = post.location;
                if (loc.region) this.uniqueRegions.add(loc.region);
                if (loc.city) this.uniqueCities.add(loc.city);
                if (loc.fullLocation) this.uniqueLocations.add(loc.fullLocation);

                if (post.department?.id && post.department?.label) {
                    this.uniqueDepartments.set(post.department.id, post.department.label);
                }

                post.customField?.forEach(field => {
                    if (!this.customFields.has(field.fieldId)) {
                        this.customFields.set(field.fieldId, new Map());
                    }
                    this.customFields.get(field.fieldId).set(field.valueId, field.valueLabel);
                });
            });
        } catch (err) {
            console.error('Initial fetch error:', err);
        }
    }

    renderFilters() {
        const customFieldSelects = this.showCustomFields
            ? [...this.customFields.entries()]
                .filter(([fieldId]) => !this.allowedCustomFields || this.allowedCustomFields.includes(fieldId))
                .map(([fieldId, values]) => {
                    const fieldLabel = this.customFieldLabels[fieldId] || fieldId;
                    const options = [...values.entries()].map(
                        ([valueId, valueLabel]) => `<option value="${valueId}">${valueLabel}</option>`
                    ).join('');
                    return `<select class="sr-custom-field sr-filters-option" data-field-id="${fieldId}">
                        <option value="">${fieldLabel}</option>
                        ${options}
                    </select>`;
                }).join('')
            : '';

        const filterHTML = `
            <div class="sr-filters">
                <div class="sr-filters-search">
                    <div class="sr-filters-search-controls">
                        <input type="text" class="sr-search" id="sr-search" placeholder="Search..." />
                        ${this.showRemote ? `
                        <label class="sr-locationType-label">
                            <input type="checkbox" id="sr-locationType" />
                            ${this.labelRemote}
                        </label>` : ''}
                    </div>
                    <button type="button" id="sr-reset-filters" class="sr-reset-filters">Reset Filters</button>
                </div>
                <div class="sr-filters-options">
                    ${this.showRegion ? `
                        <select class="sr-filters-option" id="sr-region">
                            <option value="">${this.labelRegion}</option>
                            ${[...this.uniqueRegions].map(r => `<option value="${r}">${r}</option>`).join('')}
                        </select>` : ''}
                    ${this.showCity ? `
                        <select class="sr-filters-option" id="sr-city">
                            <option value="">${this.labelCity}</option>
                            ${[...this.uniqueCities].map(c => `<option value="${c}">${c}</option>`).join('')}
                        </select>` : ''}
                    ${this.showLocation == '1' ? `
                        <select class="sr-filters-option" id="sr-location">
                            <option value="">${this.labelLocation}</option>
                            ${[...this.uniqueLocations].map(l => `<option value="${l}">${l}</option>`).join('')}
                        </select>` : ''}
                   
                    ${this.showDepartment ? `
                        <select class="sr-filters-option" id="sr-department">
                            <option value="">${this.labelDepartment}</option>
                            ${[...this.uniqueDepartments.entries()].map(([id, label]) =>
                            `<option value="${id}">${label}</option>`).join('')}
                        </select>` : ''}
                    ${customFieldSelects}
                </div>
                
            </div>
            <div class="sr-job-list-table-container">
                <table class="sr-job-list-table" style="">
                    <thead>
                        <tr class="srJobListTitles">
                            <th class="srJobListJobTitle">
                                <nobr>Job Title</nobr>
                            </th>
                            <th class="srJobListTypeOfEmployment">
                                <nobr>Type of Employment</nobr>
                            </th>
                            <th class="srJobListDepartment">
                                <nobr>Department</nobr>
                            </th>
                            <th class="srJobListLocation">
                                <nobr>Location</nobr>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="sr-job-list ${this.rowClickable == 1 ? 'row-clickable' : ''}" id="sr-job-list"></tbody>
                </table>
            </div>
            <div class="sr-pagination" id="sr-pagination"></div>
        `;
        this.container.innerHTML = filterHTML;
    }

    addFilterEvents() {
        document.getElementById('sr-search')?.addEventListener('input', e => {
            this.filters.q = e.target.value.toLowerCase();
            this.currentPage = 1;
            this.renderPostings();
        });

        ['region', 'city', 'location', 'department'].forEach(field => {
            document.getElementById(`sr-${field}`)?.addEventListener('change', e => {
                const filterName = field.replace('-', '');
                this.filters[filterName] = e.target.value;
                this.currentPage = 1;
                this.renderPostings();
            });
        });

        document.getElementById('sr-locationType')?.addEventListener('change', e => {
            this.filters.locationType = e.target.checked ? 'REMOTE' : 'ANY';
            this.currentPage = 1;
            this.renderPostings();
        });

        this.container.querySelectorAll('.sr-custom-field')?.forEach(select => {
            select.addEventListener('change', e => {
                const fieldId = e.target.dataset.fieldId;
                const value = e.target.value;
                if (value) {
                    this.customFieldFilters[fieldId] = [value];
                } else {
                    delete this.customFieldFilters[fieldId];
                }
                this.currentPage = 1;
                this.renderPostings();
            });
        });

        document.getElementById('sr-reset-filters')?.addEventListener('click', () => {
            // Reset the main filters
            this.filters = {
                region: '',
                city: '',
                fullLocation: '',
                q: '',
                locationType: 'ANY',
                department: '',
            };
            this.customFieldFilters = {};
            this.currentPage = 1;

            // Clearing values in the DOM
            document.getElementById('sr-search').value = '';
            document.getElementById('sr-locationType').checked = false;

            ['region', 'city', 'location', 'department'].forEach(field => {
                const el = document.getElementById(`sr-${field}`);
                if (el) el.value = '';
            });

            this.container.querySelectorAll('.sr-custom-field')?.forEach(select => {
                select.value = '';
            });

            this.renderPostings();
        });

    }

    async renderPostings() {
        const listContainer = document.getElementById('sr-job-list');
        const paginationContainer = document.getElementById('sr-pagination');
        listContainer.innerHTML = `<tr class="srJobListJobOdd">
        <td colspan="4" class="srJobListJobTitle"><div class="sr-loading-indicator-wrapper"><div class="sr-loading-indicator"></div></div></td>
    </tr>`;

        const offset = (this.currentPage - 1) * this.limit;
        const queryParams = new URLSearchParams({
            limit: this.limit,
            offset: offset,
            destination: 'PUBLIC',
            country: 'au'
        });

        if (this.filters.q) queryParams.append('q', this.filters.q);
        if (this.filters.city) queryParams.append('city', this.filters.city);
        if (this.filters.region) queryParams.append('region', this.filters.region);
        if (this.filters.fullLocation) queryParams.append('location', this.filters.fullLocation);
        if (this.filters.locationType) queryParams.append('locationType', this.filters.locationType);
        if (this.filters.department) queryParams.append('department', this.filters.department);

        for (const [fieldId, valueIds] of Object.entries(this.customFieldFilters)) {
            if (valueIds.length > 0) {
                queryParams.append(`custom_field.${fieldId}`, valueIds.join(','));
            }
        }

        const url = `${this.apiUrl}?${queryParams.toString()}`;

        try {
            const res = await fetch(url);
            const data = await res.json();
            const postings = data.content;
            this.totalFound = data.totalFound;

            const jobsHtml = await Promise.all(postings.map(async post => {
                const url = await this.fetchPostingUrl(post.ref);

                const rowHtml = this.rowClickable === '1'
                    ? `
                    <tr tabindex="0" class="srJobListJobOdd" onclick="window.open('${url}')">
                        <td class="srJobListJobTitle"><h4>${post.name}</h4></td>
                        <td class="srJobListTypeOfEmployment">${post.typeOfEmployment.label}</td>
                        <td class="srJobListDepartment">${post.department.label}</td>
                        <td class="srJobListLocation">
                            ${post.location.city}, ${post.location.region}
                        </td>
                    </tr>
                `
                            : `
                    <tr tabindex="0" class="srJobListJobOdd">
                        <td class="srJobListJobTitle"><a href="${url}" target="_blank"><h4>${post.name}</h4></a></td>
                        <td class="srJobListTypeOfEmployment">${post.typeOfEmployment.label}</td>
                        <td class="srJobListDepartment">${post.department.label}</td>
                        <td class="srJobListLocation">
                            ${post.location.city}, ${post.location.region}
                        </td>
                    </tr>
                `;

                return rowHtml;
            }));


            listContainer.innerHTML = jobsHtml.length ? jobsHtml.join('') : '<p>No results found.</p>';
            this.renderPagination(paginationContainer);

        } catch (err) {
            console.error('Postings fetch error:', err);
            listContainer.innerHTML = '<p>Failed to load jobs. Please try again later.</p>';
        }
    }

    renderPagination(paginationContainer) {
        const totalPages = Math.ceil(this.totalFound / this.limit);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }

        let paginationHTML = '';
        for (let i = 1; i <= totalPages; i++) {
            paginationHTML += `<button class="page-btn ${this.currentPage == i ? 'active' : ''}" data-page="${i}">${i}</button>`;
        }
        paginationContainer.innerHTML = paginationHTML;

        paginationContainer.querySelectorAll('.page-btn').forEach(button => {
            button.addEventListener('click', () => {
                this.currentPage = parseInt(button.getAttribute('data-page'));
                this.renderPostings();
            });
        });
    }

    async fetchPostingUrl(ref) {
        try {
            const res = await fetch(ref);
            const data = await res.json();
            return data.postingUrl || '#';
        } catch (err) {
            console.error('URL fetch error:', err);
            return '#';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new SmartRecruitersApp('sr-job-app');
});

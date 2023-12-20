let allEmployees = [];
const urlOrigin = window.location.origin;
const employeesPath = '/api/employees';

const searchBar = document.getElementById('search');

const suggestionList = document.createElement('ul');
suggestionList.id = 'suggestion-list';
searchBar.parentNode.appendChild(suggestionList);

fetchAllEmployees()
    .then(() => {
        searchBar.addEventListener('input', debounce(handleInput, 500));
        searchBar.addEventListener('blur', clearSuggestionList);
    })



// Fetch all employee data
async function fetchAllEmployees() {
    return fetch(urlOrigin + employeesPath)
        .then(response => response.json())
        .then(data => data.employees)
        .then(employees => {
            allEmployees = employees.map(employee => {
                return {id: employee.id, name: employee.name}
            });
        })
}


/**
 *
 * @param {string} input - input from search bar
 * @returns {Array<{id: Number, name: string}>} - array of employee objects
 */
function filterEmployees(input) {
    return allEmployees.filter(employee =>
        employee.name.toLowerCase().includes(input.toLowerCase())
    );
}


/**
 * Handle input from search bar
 *
 * @param {KeyboardEvent} event
 */
function handleInput(event) {
    const input = event.target.value;
    if (input.length >= 3) {
        const filteredEmployees = filterEmployees(input);
        createSuggestionList(filteredEmployees, input);
    } else {
        clearSuggestionList();
    }
}


/**
 *  Create suggestion list
 *  @param {Array<{id: Number, name: string}>} data - array of employee objects
 *  @param {string} input - input from search bar
 */
function createSuggestionList(data, input) {
    const list = document.getElementById('suggestion-list');
    list.innerHTML = '';
    if (data.length === 0) {
        list.innerHTML = '<li>No matching employees found</li>';
    } else {
        data.forEach(employee => {
            const listItem = document.createElement('li');
            listItem.innerHTML = employee.name.replace(new RegExp(`(${input})`, 'ig'), '<mark>$1</mark>');
            listItem.addEventListener('click', () => {
                window.location.href = urlOrigin + `/employees/${employee.id}`;
            });
            list.appendChild(listItem);
        });
    }
}

function clearSuggestionList() {
    const list = document.getElementById('suggestion-list');
    list.innerHTML = '';
}

/**
 *
 * @param {Function} func function to be executed
 * @param {Number} timeout time in milliseconds
 * @returns {(function(...[*]): void)|*}
 */

function debounce(func, timeout = 500) {
    let timer;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timer);
            func(...args);
        };
        clearTimeout(timer);
        timer = setTimeout(later, timeout);
    };
}



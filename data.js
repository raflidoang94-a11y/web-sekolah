// data.js - PHP Backend API functions for website

// Generic CRUD functions using fetch API
async function getData(type) {
    try {
        const response = await fetch(`api.php?type=${type}`);
        if (!response.ok) throw new Error('Network response was not ok');
        return await response.json();
    } catch (error) {
        console.error('Error fetching data:', error);
        return [];
    }
}

async function addData(type, item) {
    try {
        const response = await fetch(`api.php?type=${type}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(item),
        });
        if (!response.ok) throw new Error('Network response was not ok');
        return await response.json();
    } catch (error) {
        console.error('Error adding data:', error);
        return null;
    }
}

async function updateData(type, id, updatedItem) {
    try {
        const response = await fetch(`api.php?type=${type}&id=${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(updatedItem),
        });
        if (!response.ok) throw new Error('Network response was not ok');
        return await response.json();
    } catch (error) {
        console.error('Error updating data:', error);
        return null;
    }
}

async function deleteData(type, id) {
    try {
        const response = await fetch(`api.php?type=${type}&id=${id}`, {
            method: 'DELETE',
        });
        if (!response.ok) throw new Error('Network response was not ok');
        return true;
    } catch (error) {
        console.error('Error deleting data:', error);
        return false;
    }
}

// Specific functions for each data type
async function getNews() { return await getData('news'); }
async function addNews(item) { return await addData('news', item); }
async function updateNews(id, item) { return await updateData('news', id, item); }
async function deleteNews(id) { return await deleteData('news', id); }

async function getTeachers() { return await getData('teachers'); }
async function addTeacher(item) { return await addData('teachers', item); }
async function updateTeacher(id, item) { return await updateData('teachers', id, item); }
async function deleteTeacher(id) { return await deleteData('teachers', id); }

async function getPrograms() { return await getData('programs'); }
async function addProgram(item) { return await addData('programs', item); }
async function updateProgram(id, item) { return await updateData('programs', id, item); }
async function deleteProgram(id) { return await deleteData('programs', id); }

async function getExtracurricular() { return await getData('extracurricular'); }
async function addExtracurricular(item) { return await addData('extracurricular', item); }
async function updateExtracurricular(id, item) { return await updateData('extracurricular', id, item); }
async function deleteExtracurricular(id) { return await deleteData('extracurricular', id); }

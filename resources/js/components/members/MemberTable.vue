
<script setup>
import { ref, computed } from 'vue';

// Temporary member data
const members = ref([
    {
        id: 1,
        name: 'Dulal Hossin',
        status: 'Active',
    },
    {
        id: 2,
        name: 'Nasrin Ara',
        status: 'Inactive',
    },
    {
        id: 3,
        name: 'Rimon Ahmed',
        status: 'Active',
    },
    {
        id: 4,
        name: 'Rifat Hasan',
        status: 'Active',
    },
]);

// Search input
const search = ref('');

// Filter members based on search
const filteredMembers = computed(() => {
    return members.value.filter((member) =>
        member.name.toLowerCase().includes(search.value.toLowerCase())
    );
});
</script>

<template>
    <div>
        <h2>Member Management</h2>

        <input
            v-model="search"
            type="text"
            placeholder="Search member..."
        />

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="member in filteredMembers" :key="member.id">
                    <td>{{ member.name }}</td>
                    <td>{{ member.status }}</td>
                </tr>

                <tr v-if="filteredMembers.length === 0">
                    <td colspan="2">No members found.</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

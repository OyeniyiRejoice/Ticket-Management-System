import { defineStore } from 'pinia';
import { reactive } from 'vue';

function storageKeyForUser() {
  try {
    const s = JSON.parse(localStorage.getItem('ticketapp_session'));
    return s?.email ? `tickets_${s.email}` : 'tickets';
  } catch (err) {
    return 'tickets';
  }
}

export const useTicketStore = defineStore('ticket', () => {
  const tickets = reactive([]);

  // load initial tickets for current session
  function load() {
    const key = storageKeyForUser();
    try {
      const raw = localStorage.getItem(key);
      const parsed = raw ? JSON.parse(raw) : [];
      tickets.splice(0, tickets.length, ...parsed);
    } catch (err) {
      console.warn('Failed to load tickets from localStorage', err);
      tickets.splice(0, tickets.length);
    }
  }

  function save() {
    const key = storageKeyForUser();
    try {
      localStorage.setItem(key, JSON.stringify(tickets));
    } catch (err) {
      console.error('Failed to save tickets', err);
    }
  }

  function addTicket(ticket) {
    // ensure required fields and associate with current user
    const keyUser = (() => {
      try { return JSON.parse(localStorage.getItem('ticketapp_session'))?.email; } catch { return null; }
    })();
    const t = { id: ticket.id || Date.now(), title: ticket.title, description: ticket.description || '', status: ticket.status || 'open', user: ticket.user || keyUser };
    tickets.push(t);
    save();
  }

  function updateTicket(id, updated) {
    const index = tickets.findIndex(t => t.id === id);
    if (index !== -1) tickets[index] = { ...tickets[index], ...updated };
    save();
  }

  function deleteTicket(id) {
    const index = tickets.findIndex(t => t.id === id);
    if (index !== -1) tickets.splice(index, 1);
    save();
  }

  // cross-tab sync
  function storageHandler(e) {
    if (!e.key) return;
    const expected = storageKeyForUser();
    if (e.key === expected) {
      try {
        const newVal = e.newValue ? JSON.parse(e.newValue) : [];
        tickets.splice(0, tickets.length, ...newVal);
      } catch (err) {
        console.warn('Failed to parse storage event value for tickets', err);
      }
    }
  }

  if (typeof window !== 'undefined') window.addEventListener('storage', storageHandler);

  // initial load
  load();

  return { tickets, addTicket, updateTicket, deleteTicket, load };
});

export default (projects) => ({
    projects,
    active: 0,
    get current() { return this.projects[this.active]; },
    select(index) { this.active = index; },
    open(index) {
        this.select(index);
        this.$refs.projectDialog.showModal();
    },
    step(direction) {
        this.active = (this.active + direction + this.projects.length) % this.projects.length;
    },
});

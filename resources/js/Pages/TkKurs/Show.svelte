<script lang="ts">
    const { kurs } = $props();
    const sprops = JSON.stringify(kurs);
    console.log('sprops', sprops);
</script>

<svelte:head>
    <title>Technik-Kurs</title>
</svelte:head>

<p>props {sprops}</p>

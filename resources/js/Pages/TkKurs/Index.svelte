<script lang="ts">
    const { kurse } = $props();
    const sprops = JSON.stringify(kurse);
    console.log('sprops', sprops);
</script>

<svelte:head>
    <title>Technik-Kurse</title>
</svelte:head>

<p>props {sprops}</p>

[![DOI](https://zenodo.org/badge/github/1516580233.svg)](https://doi.org/10.5281/zenodo.25767172)

# HyPE
Hypergeometric Protein domain Enrichment

Functional interpretation in the genomic era usually employs gene function prediction, gene ontology and pathway enrichment. For model organisms this is straightforward since annotations are readily available and gene ontologies have been curated extensively.

Non-model organisms do not have the same luck, due to the lack of sequence similarity, presence of alternative and novel pathways, as well as repurposing of existing pathways, gene ontologies might not accurately reflect the functions encoded in the proteins of non-model organisms.

Protein domains on the other hand, provide a robust, albeit more granular, framework for exploring gene functions.

There are readily available tools for gene enrichment analysis based on gene ontologies, however, the same is not true for protein domains.

Here we present HyPE (Hypergeometric Protein-domain Enrichment), a simple tool for performing genome-wide analysis of enrichment (or purification) of domains using the output of interproscan.

This is the repository for the web version of HyPE which can be readily deployed in a local server (see [deployment](deployment.md) for more details)

The use of protein domains offers some advantages over the use of gene ontologies, to name a few:

- Protein domains are easier to detect using standard tools like [InterProScan](https://www.ebi.ac.uk/interpro/), [Panther score](https://pantherdb.org/) and [PANNZER2](http://ekhidna2.biocenter.helsinki.fi/sanspanz/) 
- Protein domains do not depend on hierarchical classification schemes
- Protein domains are agnostic to the taxonomy and curation-level of a given organism

# Principle

Let's suppose the following scenario
- 1000 proteins were detected in an mass-spectrometry experiment
- 50 of those proteins were found to be overexpressed
- A conserved domain was found in 25 of the total proteins
- The same conserved domain was found in 10 of the overexpressed proteins

In such scenario:
> `[k, M, n, N] = [10, 1000, 25, 50]`
> 
> `k = 10` → Number of occurrences of domain in sub-set
> 
> `M = 1000` → Universe (total number of proteins)
> 
> `n = 25` → Number of occurrences of domain in universe
> 
> `N = 50` → Subset (number of sampled proteins)


HyPE calculates a 95%-confidence interval of finding at random that domain in the 50 sampled proteins, in the example above, such inteval is `[0..4]`.

Since the domain was found 10 times in the sampled set (50 proteins), it is clear that the domain is over-represented, the associated p-value for that over-representation is 7.25×10<sup>-8</sup> using the survival function for finding at least 10 occurrences of the domain.

# Multiple test correction and FDR

Since there will be hundreds if not thousands of conserved domains in the proteome, HyPE performs an independent hypergeometric test for each of them, then collects the p-values and performs a Benjamini/Hochberg correction for false discovery rate returning q-values to filter statistically significant overrepresented domains.

# Web interface

While the command-line version can be readily used for large-scale analysis (i.e. testing multiple gene-sets or testing multiple species), the web interface is more suitable for manually exploring over-representation in a user-friendly way.

To use the web application (assuming it was deployed correctly in the web-server, see [deployment](deployment.md)) simply follow these steps:

1. Upload your InterProScan results file in .tsv format, or select existing jobs, the backend automatically detects if there are existing jobs stored in the hype directory

<img src="images/00_ipr_input.png" width="450" >

2. Adjust the parameters to your needs

<img src="images/01_settings.png" width="450"/>

|Parameter|Default value|Effect|Command line equivalent|Notes|
|---------|-------------|------|-----------------------|----|
|Annotation source|Pfam|Keeps only domains from this source|`--ann_source`|Only valid with the integrated domains turned **off**|
|Integrated domains|On|Aggregates multiple domain sources into *IPR* accession numbers|`--run_mode`|Bypasses the annotation source option|
|e-value|1×10<sup>-3</sup>|Keeps only domains with e-value equal or lower than this|`--e_value`|Only affects the value of [`n`](#principle)|
|Filter by|q-value|Indicates whether to use the q-value or the p-value for filtering |`--crit`|Filtering by p-value is not recommended, use at your own risk|
|p-value cutoff|0.05|If the filtering criterion is p-value, only keep domains that are over-represented with p-values lower than this cutoff |`--p_value`|Filtering by p-value is not recommended, use at your own risk|
|q-value cutoff|0.05|If the filtering criterion is q-value, only keep domains that are over-represented with q-values lower than this cutoff |`--q_value`||

> Notes on annotation sources
>
> By default HyPE runs in "integrated mode" which means it takes the output of InterProScan and aggregates multiple sources of annotation using the integrated accession numbers of InterPro.
>
> For example, the following domains point to similar functional properties:
>
> - [cd00051](https://www.ebi.ac.uk/interpro/entry/cdd/CD00051/) (`--ann_source CDD`)
> - [PF13833](https://www.ebi.ac.uk/interpro/entry/pfam/PF13833/) (`--ann_source Pfam`)
> - [PF13202](https://www.ebi.ac.uk/interpro/entry/pfam/PF13202/) (`--ann_source Pfam`)
> - [SM00054](https://www.ebi.ac.uk/interpro/entry/smart/SM00054/) (`--ann_source SMART`)
>
> Thus, instead of running HyPE three times (one per annotation source), the user can run HyPE in integrated mode and those accession numbers will be aggregated into a single entry ([IPR002048](https://www.ebi.ac.uk/interpro/entry/InterPro/IPR002048/))
>
> There are pros and cons of using `--run_mode normal` or  `--run_mode integrated`, an advantage of using integrated searches is that the user will have more information from the results, however, not all domains have an associated integrated entry, thus, some results might be lost by using `--run_mode integrated`.
>
> Should the user decide to go for `--run_mode normal`, HyPE supports the following sources of annotation

<img src="images/02_settings_source.png" width="450" />

1. Specify your background gene list and your sub-set gene list

<img src="images/03_list_input.png" width="450" />

> Perhaps this is the most important input of the HyPE program and it is related to the number of genes that are detected in an experiment (if there was an experiment at-all). If a user specifies a full proteome or full genome as the background, but not all of it was detected in the experiment, the p-values are artifically low because the hypergeometric distribution of the presence for a given domain, naturally *expects* a smaller number of occurrences (see table below), so, if the gene sub-set remains the same but the universe is not properly defined, the user be misinterpreting the results.
> 
> **Table 1** Effect of the background size on the detection of overrepresented functional domains while maintaining the gene-set list constant. The annotations correspond to functional domains present in the genome of *Perkinsus chesapeaki* ATCC 50807, the background corresponds to different randomly selected genes, and the gene-set corresponds to genes with tandem duplications. As the background gene list increases (first column), the number of overrepresented domains also increases (second column). The least significant domain using a large background set (IPR000668) is not even detected when using a small background set (columns 3-5). The most significant domain (IPR036259) is found in all instances, however, the q-values change drastically.
>
> |BG size|Domains found|  p-value| q-value|interval|  p-value|  q-value|interval|
> |------:|------------:|--------:|-------:|:------:|--------:|--------:|:------:|
> |       |             |IPR000668|        |        |IPR036259|         |        |
> |   5000|           22|      N/A|     N/A|     N/A|7.468E-17|1.244E-13|[69, 92]|
> |  10000|          112|      N/A|     N/A|     N/A|4.248E-33|1.238E-29|[39, 62]|
> |  15000|          207| 5.10E-04|1.55E-02|[10, 25]|8.725E-35|3.122E-31|[32, 55]|
> |  20000|          223| 1.63E-03|3.11E-02|[11, 26]|3.749E-38|1.523E-34|[28, 50]|
> |  45000|          232| 1.63E-03|3.60E-02|[11, 26]|5.487E-40|2.401E-36|[25, 47]|
> |  29997|          232| 2.26E-03|4.38E-02|[11, 26]|7.786E-41|3.486E-37|[24, 45]|

4. Once all inputs have been set, the user can simply press "HyPE!" and the backend takes care of the rest.

<img src="images/04_actions.png" width="450" />

5. After the HyPE run finishes, the web-site will print a summary, including some important parameters of the run.

<img src="images/05_summay.png" width="450" />

6. By clicking on the blue button will produce a tsv file with the HyPE results

<img src="images/06_table_download.png" width="450"/>

7. The main advantage of using the web version of HyPE is that it automatically produces links pointing to the entries of the over-represented domains. In addition, the web version of HyPE uses the InterProScan API to fetch the literature associated with the over-represented domains in the gene-set, the user simply has to click on the magnifying glass next to the description of each of the over-represented domains

<img src="images/07_example_output.png" width="450"/>

8. The API results include an extended description of the over-represented domains as well as direct links to the literature associated to said domains.

<img src="images/08_api_output.png" />


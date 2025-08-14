<?xml version="1.0" encoding="UTF-8" standalone="no"?><!DOCTYPE article PUBLIC "-//NLM//DTD JATS (Z39.96) Journal Publishing DTD v1.2 20190208//EN" "http://jats.nlm.nih.gov/publishing/1.2/JATS-journalpublishing1.dtd">
<article xmlns:mml="http://www.w3.org/1998/Math/MathML" xmlns:xlink="http://www.w3.org/1999/xlink" article-type="software-tool">
    <front>
        <journal-meta>
            <journal-id journal-id-type="pmc">F1000Research</journal-id>
            <journal-title-group>
                <journal-title>F1000Research</journal-title>
            </journal-title-group>
            <issn pub-type="epub">2046-1402</issn>
            <publisher>
                <publisher-name>F1000 Research Limited</publisher-name>
                <publisher-loc>London, UK</publisher-loc>
            </publisher>
        </journal-meta>
        <article-meta>
            <article-id pub-id-type="doi">10.12688/f1000research.16483.2</article-id>
            <article-categories>
                <subj-group subj-group-type="heading">
                    <subject>Software Tool Article</subject>
                </subj-group>
                <subj-group>
                    <subject>Articles</subject>
                </subj-group>
            </article-categories>
            <title-group>
                <article-title>FDTool: a Python application to mine for functional dependencies and candidate keys in tabular data</article-title>
                <fn-group content-type="pub-status">
                    <fn>
                        <p>[version 2; peer review: 2 approved]</p>
                    </fn>
                </fn-group>
            </title-group>
            <contrib-group>
                <contrib contrib-type="author" corresp="yes">
                    <name>
                        <surname>Buranosky</surname>
                        <given-names>Matt</given-names>
                    </name>
                    <role content-type="http://credit.casrai.org/">Software</role>
                    <role content-type="http://credit.casrai.org/">Writing &#x2013; Original Draft Preparation</role>
                    <uri content-type="orcid">https://orcid.org/0000-0001-9778-243X</uri>
                    <xref ref-type="corresp" rid="c1">a</xref>
                    <xref ref-type="aff" rid="a1">1</xref>
                </contrib>
                <contrib contrib-type="author" corresp="no">
                    <name>
                        <surname>Stellnberger</surname>
                        <given-names>Elmar</given-names>
                    </name>
                    <role content-type="http://credit.casrai.org/">Software</role>
                    <xref ref-type="aff" rid="a2">2</xref>
                </contrib>
                <contrib contrib-type="author" corresp="no">
                    <name>
                        <surname>Pfaff</surname>
                        <given-names>Emily</given-names>
                    </name>
                    <role content-type="http://credit.casrai.org/">Data Curation</role>
                    <xref ref-type="aff" rid="a3">3</xref>
                </contrib>
                <contrib contrib-type="author" corresp="no">
                    <name>
                        <surname>Diaz-Sanchez</surname>
                        <given-names>David</given-names>
                    </name>
                    <role content-type="http://credit.casrai.org/">Funding Acquisition</role>
                    <xref ref-type="aff" rid="a1">1</xref>
                </contrib>
                <contrib contrib-type="author" corresp="no">
                    <name>
                        <surname>Ward-Caviness</surname>
                        <given-names>Cavin</given-names>
                    </name>
                    <role content-type="http://credit.casrai.org/">Supervision</role>
                    <role content-type="http://credit.casrai.org/">Writing &#x2013; Review &amp; Editing</role>
                    <xref ref-type="aff" rid="a1">1</xref>
                </contrib>
                <aff id="a1">
                    <label>1</label>National Health and Environmental Effects Research Laboratory, United States Environmental Protection Agency, Chapel Hill, NC, USA</aff>
                <aff id="a2">
                    <label>2</label>University of Klagenfurt, Klagenfurt, Austria</aff>
                <aff id="a3">
                    <label>3</label>University of North Carolina at Chapel Hill, Chapel Hill, NC, USA</aff>
            </contrib-group>
            <author-notes>
                <corresp id="c1">
                    <label>a</label>
                    <email xlink:href="mailto:mburanosky17@gmail.com">mburanosky17@gmail.com</email>
                </corresp>
                <fn fn-type="con">
                    <p>MB and ES designed and implemented the software. MB wrote the manuscript. CWC supervised MB, and reviewed the manuscript. EP maintained the research data. DDS coordinated the funding for the project. All authors agreed to the final content of the manuscript.</p>
                </fn>
                <fn fn-type="conflict">
                    <p>No competing interests were disclosed.</p>
                </fn>
            </author-notes>
            <pub-date pub-type="epub">
                <day>19</day>
                <month>6</month>
                <year>2019</year>
            </pub-date>
            <pub-date pub-type="collection">
                <year>2018</year>
            </pub-date>
            <volume>7</volume>
            <elocation-id>1667</elocation-id>
            <history>
                <date date-type="accepted">
                    <day>14</day>
                    <month>6</month>
                    <year>2019</year>
                </date>
            </history>
            <permissions>
                <copyright-statement>Copyright: &#x00a9; 2019 Buranosky M et al.</copyright-statement>
                <copyright-year>2019</copyright-year>
                <license xlink:href="http://creativecommons.org/licenses/by/4.0/">
                    <license-p>This is an open access article distributed under the terms of the Creative Commons Attribution Licence, which permits unrestricted use, distribution, and reproduction in any medium, provided the original work is properly cited.</license-p>
                </license>
            </permissions>
            <self-uri content-type="pdf" xlink:href="https://f1000researchdata.s3.amazonaws.com/manuscripts/21548/e3c262e8-e44a-4532-80b6-54a5a04e5d72_16483_-_matthew_buranosky_v2.pdf"/>
            <abstract>
                <p>Functional dependencies (FDs) and candidate keys are essential for table decomposition,&#x00a0;database normalization, and data cleansing. In this paper, we present FDTool, a command&#x00a0;line Python application to discover minimal FDs in tabular datasets and infer equivalent attribute&#x00a0;sets and candidate keys from them. The runtime and memory costs associated with&#x00a0;seven published FD discovery algorithms are given with an overview of their theoretical foundations.&#x00a0;Previous research establishes that FD_Mine is the most efficient FD discovery algorithm when applied&#x00a0;to datasets with many rows (&gt; 100,000 rows) and few columns (&lt; 14 columns). This puts&#x00a0;it in a special position to rule mine clinical and demographic datasets, which often consist&#x00a0;of long and narrow sets of participant records. The structure of FD_Mine is described and&#x00a0;supplemented with a formal proof of the equivalence pruning method used. FDTool is a&#x00a0;re-implementation of FD_Mine with additional features added to improve performance and&#x00a0;automate typical processes in database architecture. The experimental results of applying&#x00a0;FDTool to 13 datasets of different dimensions are summarized in terms of the number of&#x00a0;FDs checked, the number of FDs found, and the time it takes for the code to terminate. We&#x00a0;find that the number of attributes in a dataset has a much greater effect on the runtime and&#x00a0;memory costs of FDTool than does row count. The last section explains in detail how the&#x00a0;FDTool application can be accessed, executed, and further developed.</p>
            </abstract>
            <kwd-group kwd-group-type="author">
                <kwd>Functional dependencies</kwd>
                <kwd>Data mining</kwd>
                <kwd>Electronic health records</kwd>
                <kwd>Relational database</kwd>
                <kwd>FDTool</kwd>
                <kwd>Rule discovery</kwd>
            </kwd-group>
            <funding-group>
                <award-group id="fund-1" xlink:href="http://dx.doi.org/10.13039/100000139">
                    <funding-source>U.S. Environmental Protection Agency</funding-source>
                </award-group>
                <funding-statement>This work was funded by the US Environmental Protection Agency. The work presented here does not necessarily reflect the views or policy of the EPA. Any mention of trade names does not constitute endorsement by the EPA.</funding-statement>
                <funding-statement>
                    <italic>The funders had no role in study design, data collection and analysis, decision to publish, or preparation of the manuscript.</italic>
                </funding-statement>
            </funding-group>
        </article-meta>
        <notes>
            <sec sec-type="version-changes">
                <label>Revised</label>
                <title>Amendments from Version 1</title>
                <p>In response to the reviewers&#x2019; comments, in this revision we corrected grammatical and typographical errors. In the abstract, we clarify that the experimental comparison of several functional dependency algorithms is referenced from previous research. In the sentence following Definition 6, we substituted the phrase &#x201c;determines equivalent attributes sets 
                    <italic>with</italic>&#x201d; with &#x201c;determines equivalent attribute sets 
                    <italic>using</italic>&#x201d;, since the FDTool code uses the functional dependencies discovered at each level to generate equivalent attribute sets. We uploaded publicly available data with the same shape and structure as the 13 CARES datasets. We base all simulation studies on the publicly available data, which can be found in 
                    <italic>FDTool/data/input/CARES/</italic> as part of the FDTool repository and archived our 
                    <ext-link ext-link-type="uri" xlink:href="https://doi.org/10.5281/zenodo.1442842">Zenodo project</ext-link>.</p>
            </sec>
        </notes>
    </front>
    <body>
        <sec sec-type="intro">
            <title>Introduction</title>
            <p>Functional dependencies (FDs) are key to understanding how attributes in a database schema relate to one another. An FD defines a rule constraint between two sets of attributes in a relation
                <sup>
                    <xref ref-type="other" rid="FN1">1</xref>
                </sup> 
                <italic>r</italic>(
                <italic>U</italic>), where 
                <italic>U</italic> = {
                <italic>v</italic>
                <sub>1</sub>,
                <italic>v</italic>
                <sub>2</sub>,&#x2026;,
                <italic>v</italic>
                <sub>
                    <italic>m</italic>
                </sub>} is a finite set of attributes (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic>, 2002</xref>). A combination of attributes over a dataset is called a 
                <italic>candidate</italic> (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic>, 2002</xref>). An FD 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic> asserts that the values of candidate 
                <italic>X</italic> uniquely determine those of candidate 
                <italic>Y</italic> (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic>, 2002</xref>). For example, the social security number (SSN) attribute in a dataset of public records functionally determines the first name attribute. Because the FD holds, we write {
                <italic>SSN</italic>} &#x2192; {
                <italic>first</italic>_
                <italic>name</italic>}.</p>
            <p>
                <bold>Definition 1.</bold> A 
                <italic>functional dependency X</italic> &#x2192; 
                <italic>Y</italic>, where 
                <italic>X</italic>,
                <italic>Y</italic> &#x2286; 
                <italic>U</italic>, is satisfied by 
                <italic>r</italic>(
                <italic>U</italic>), if for all pairs of tuples 
                <italic>t
                    <sub>i</sub>
                </italic>, 
                <italic>t
                    <sub>j</sub> </italic>&#x2208; 
                <italic>r</italic>(
                <italic>U</italic>), we have that 
                <italic>t
                    <sub>i</sub>
                </italic> [
                <italic>X</italic>] = 
                <italic>t
                    <sub>j</sub>
                </italic> [
                <italic>X</italic>] implies 
                <italic>t
                    <sub>i</sub>
                </italic> [
                <italic>Y</italic>] = 
                <italic>t
                    <sub>j</sub>
                </italic> [
                <italic>Y</italic>] (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>In this case, 
                <italic>X</italic> is the 
                <italic>left-hand side</italic> of an FD, and 
                <italic>Y</italic> is the 
                <italic>right-hand side</italic> (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic>, 2002</xref>). If 
                <italic>Y</italic> is not functionally dependent on any proper subset of 
                <italic>X</italic>, then 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic> is 
                <italic>minimal</italic> (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic>, 2002</xref>). Minimal FDs are our only concern in rule mining FDs, since all other FDs are logically implied. For instance, if we know {
                <italic>SSN</italic>} &#x2192; {
                <italic>first</italic>_
                <italic>name</italic>}, then we can infer that {
                <italic>SSN</italic>, 
                <italic>last</italic>_
                <italic>name</italic>} &#x2192; {
                <italic>first</italic>_
                <italic>name</italic>}.</p>
            <sec>
                <title>Power set lattice</title>
                <p>The search space for FDs can be represented as a 
                    <italic>power set lattice</italic> of nonempty attribute combinations. 
                    <xref ref-type="fig" rid="f1">Figure 1</xref> gives the nonempty attribute combinations of a relation 
                    <italic>r</italic>(
                    <italic>U</italic>) such that 
                    <italic>U</italic> = {
                    <italic>A</italic>,
                    <italic>B</italic>,
                    <italic>C</italic>,
                    <italic>D</italic>}. There are 2
                    <sup>
                        <italic>n</italic>
                    </sup> &#x2013; 1 = 2
                    <sup>4</sup> &#x2013; 1 = 15 attribute subsets in the power set lattice (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). Each combination 
                    <italic>X</italic> of the attributes in 
                    <italic>U</italic> can be the left-hand side of an FD 
                    <italic>X</italic> &#x2192; 
                    <italic>Y</italic> such that 
                    <italic>X</italic> &#x2192; 
                    <italic>Y</italic> is satisfied by relation 
                    <italic>r</italic>(
                    <italic>U</italic>) (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). Since the attribute set itself 
                    <italic>U</italic> trivially determines each one of its proper subsets, it can be ignored as a candidate. There remain 2
                    <sup>
                        <italic>n</italic>
                    </sup> &#x2013; 2 = 2
                    <sup>4</sup> &#x2013; 2 = 14 nonempty subsets of 
                    <italic>U</italic> that are to be considered candidates.</p>
                <fig fig-type="figure" id="f1" position="float">
                    <label>Figure 1. </label>
                    <caption>
                        <title>Nonempty combinations of attributes 
                            <italic>A</italic>, 
                            <italic>B</italic>, 
                            <italic>C</italic>, and 
                            <italic>D</italic> by k-level.</title>
                    </caption>
                    <graphic xlink:href="https://f1000researchdata.s3.amazonaws.com/manuscripts/21548/1c0b8850-e38b-4aaf-9994-43df524e4fe5_figure1.gif"/>
                </fig>
                <p>There are 
                    <italic>n</italic> &#x00b7; 2
                    <sup>
                        <italic>n</italic>&#x2013;1</sup> &#x2013; 
                    <italic>n</italic> = 4 &#x00b7; 2
                    <sup>4&#x2013;1</sup> &#x2013; 4 = 28 edges (or arrows) in the semi-lattice of the complete search space for FDs in relation 
                    <italic>r</italic>(
                    <italic>U</italic>) (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). The size of the search space for FDs is exponentially related to the number of attributes in 
                    <italic>U</italic>. Hence, the search space for FDs increases quite significantly when there is a greater number of attributes in 
                    <italic>U</italic>. For instance, when there are 12 attributes in a relation, the search space for FDs climbs to 24,564. This gives reason to be cautious of runtime and memory costs when deploying a rule mining algorithm to discover FDs.</p>
            </sec>
            <sec>
                <title>Partition</title>
                <p>The algorithms used to discover FDs differ in their approach to navigating the complete search space of a relation. Their candidate pruning methods vary and sometimes the methods used to validate FDs do as well. These differences affect runtime and memory behavior when used to process tables of different dimensions.</p>
                <p>A common data structure used to validate FDs is the partition. A partition places tuples that have the same values on an attribute into the same group (
                    <xref ref-type="bibr" rid="ref-3">Yao 
                        <italic>et al.</italic>, 2002</xref>).</p>
                <p id="S1">
                    <bold>Definition 2.</bold> Let 
                    <italic>X</italic> &#x2286; 
                    <italic>U</italic> and let 
                    <italic>t</italic>
                    <sub>1</sub>,&#x2026;,
                    <italic>t
                        <sub>n</sub>
                    </italic> be all the tuples in a relation 
                    <italic>r</italic>(
                    <italic>U</italic>). The 
                    <italic>partition</italic> over 
                    <italic>X</italic>, denoted &#x220f;
                    <sub>
                        <italic>X</italic>
                    </sub>, is a set of the groups such that 
                    <italic>t
                        <sub>i</sub>
                    </italic> and 
                    <italic>t
                        <sub>j</sub>
                    </italic>, 1 &#x2264; 
                    <italic>i</italic>, 
                    <italic>j</italic> &#x2264; 
                    <italic>n</italic>, 
                    <italic>i</italic>&#x2260; 
                    <italic>j</italic>, are in the same group if and only if 
                    <italic>t
                        <sub>i</sub>
                    </italic> [
                    <italic>X</italic>] = 
                    <italic>t
                        <sub>j</sub>
                    </italic> [
                    <italic>X</italic>] (
                    <xref ref-type="bibr" rid="ref-3">Yao 
                        <italic>et al.</italic>, 2002</xref>).</p>
                <p>It follows from 
                    <xref ref-type="other" rid="S1">Definition 2</xref> that the 
                    <italic>cardinality of the partition</italic> 
                    <bold>card</bold>(&#x220f;
                    <sub>
                        <italic>A</italic>
                    </sub>(
                    <italic>r</italic>)) is the number of groups in partition &#x220f;
                    <sub>
                        <italic>A</italic>
                    </sub> (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). The cardinality of the partition offers a quick approach to validating FDs in a dataset.</p>
                <p id="S6">
                    <bold>Theorem 1.</bold> An FD 
                    <italic>X</italic> &#x2192; 
                    <italic>Y</italic> is satisfied by a relation 
                    <italic>r</italic>(
                    <italic>U</italic>) if and only if 
                    <bold>card</bold>(&#x220f;
                    <sub>
                        <italic>X</italic>
                    </sub>) = 
                    <bold>card</bold>(&#x220f;
                    <sub>
                        <italic>XY</italic>
                    </sub>) (
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic>, 1999</xref>).</p>
                <p>
                    <xref ref-type="other" rid="S6">Theorem 1</xref> provides an efficient method to check whether an FD 
                    <italic>X</italic> &#x2192; 
                    <italic>Y</italic> holds in a relation
                    <sup>
                        <xref ref-type="other" rid="FN2">2</xref>
                    </sup>. 
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic> (1999)</xref> proved it to support a fast validation method for relations consisting of a large number of tuples.</p>
            </sec>
            <sec>
                <title>Closure</title>
                <p>Efforts in relational database theory have led to more runtime and memory efficient methods to check the complete search space of a relation for FDs. In place of needing each arrow in a semi-lattice checked, we can infer the FDs that logically follow from those already discovered. Such FDs are to be discovered as a consequence of 
                    <italic>Armstrong&#x2019;s Axioms</italic> (
                    <xref ref-type="bibr" rid="ref-2">Maier, 1983</xref>) and the inference axioms derivable from them (
                    <xref ref-type="bibr" rid="ref-5">Ramakrishnan &amp; Gehrke, 2000</xref>), which are</p>
                <list list-type="bullet">
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>Reflexivity</italic>: 
                            <italic>Y</italic> &#x2286; 
                            <italic>X</italic> implies 
                            <italic>X</italic> &#x2192; 
                            <italic>Y</italic>;</p>
                    </list-item>
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>Augmentation</italic>: 
                            <italic>X</italic> &#x2192; 
                            <italic>Y</italic> implies 
                            <italic>XZ</italic> &#x2192; 
                            <italic>YZ</italic>;</p>
                    </list-item>
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>Transitivity</italic>: 
                            <italic>X</italic> &#x2192; 
                            <italic>Y</italic> and 
                            <italic>Y</italic> &#x2192; 
                            <italic>Z</italic> imply 
                            <italic>X</italic> &#x2192; 
                            <italic>Z</italic>;</p>
                    </list-item>
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>Union</italic>: 
                            <italic>X</italic> &#x2192; 
                            <italic>Y</italic> and 
                            <italic>X</italic> &#x2192; 
                            <italic>Z</italic> imply 
                            <italic>X</italic> &#x2192; 
                            <italic>YZ</italic>;</p>
                    </list-item>
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>Decomposition</italic>: 
                            <italic>X</italic> &#x2192; 
                            <italic>YZ</italic> implies that 
                            <italic>X</italic> &#x2192; 
                            <italic>Y</italic> and 
                            <italic>X</italic> &#x2192; 
                            <italic>Z</italic>.</p>
                    </list-item>
                </list>
                <p>These axioms signal the distinction between FDs that can be inferred from already discovered FDs and those that cannot (
                    <xref ref-type="bibr" rid="ref-2">Maier, 1983</xref>). Exploiting what can be derived from Armstrong&#x2019;s Axioms allows us to avoid having to check many of the candidates in a search space.</p>
                <p id="S2">
                    <bold>Definition 3.</bold> Let 
                    <italic>F</italic> be a set of functional dependencies over a dataset 
                    <italic>D</italic> and 
                    <italic>X</italic> be a candidate over 
                    <italic>D</italic>. The 
                    <italic>closure of candidate X</italic> with respect to 
                    <italic>F</italic>, denoted 
                    <italic>X</italic>
                    <sup>+</sup>, is defined as {
                    <italic>Y</italic> | 
                    <italic>X</italic> &#x2192; 
                    <italic>Y</italic> can be deduced from 
                    <italic>F</italic> by Armstrong&#x2019;s Axioms} (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
                <p>The 
                    <italic>nontrivial closure</italic>
                    <sup>
                        <xref ref-type="other" rid="FN3">3</xref>
                    </sup> 
                    <italic>of candidate X</italic> with respect to 
                    <italic>F</italic> is defined as 
                    <italic>X</italic>* = 
                    <italic>X</italic>
                    <sup>+</sup> \ 
                    <italic>X</italic> and written 
                    <italic>X</italic>* (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). 
                    <xref ref-type="other" rid="S2">Definition 3</xref> gives room to elegantly define keys. Informally, a key implies that a relation does not have two distinct tuples with the same values on those attributes. Keys uniquely identify all tuple records in a dataset.</p>
                <p id="S3">
                    <bold>Definition 4.</bold> Let 
                    <italic>R</italic> be a relational schema and 
                    <italic>X</italic> be a candidate of 
                    <italic>R</italic> over a dataset 
                    <italic>D</italic>. If 
                    <italic>X</italic> &#x222a; 
                    <italic>X</italic>* = 
                    <italic>R</italic>, then 
                    <italic>X</italic> is a 
                    <italic>key</italic> (
                    <xref ref-type="bibr" rid="ref-3">Yao 
                        <italic>et al.</italic>, 2002</xref>).</p>
                <p>A 
                    <italic>candidate key X</italic> of a relation is a minimal key for that relation. This means that there is no proper subset of 
                    <italic>X</italic> for which 
                    <xref ref-type="other" rid="S3">Definition 4</xref> holds.</p>
            </sec>
        </sec>
        <sec>
            <title>Rule mining algorithms</title>
            <p>Existing functional dependency algorithms are split between three categories: Difference- and agree-set algorithms (e.g., Dep-Miner, FastFDs), Dependency induction algorithms (e.g., FDEP), and Lattice traversal algorithms (e.g., TANE, FUN, FD_Mine, DFD) (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>).</p>
            <p>
                <italic>Difference- and agree-set algorithms</italic> model the search space of a relation as the cross product of all tuple records (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>). They search for sets of attributes agreeing on the values of certain tuple pairs. Attribute sets only functionally determine other attribute sets whose tuple pairs agree, i.e., 
                <italic>agree-sets</italic> (
                <xref ref-type="bibr" rid="ref-7">Asghar &amp; Ghenai, 2015</xref>; 
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al</italic>., 2015</xref>). Then, agree-sets are used to derive all minimal FDs.</p>
            <p>

                <italic>Dependency induction algorithms</italic> assume a base set of FDs in which each attribute functionally determines each other attribute (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>). While iterating through row data, observations are made that require certain FDs to be removed from the base set and others added to it. These observations are made by comparing tuple pairs based on the equality of their projections. After each record in a dataset is compared, the FDs left in the base set are considered valid, minimal and complete (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>).</p>
            <p>

                <italic>Lattice traversal algorithms</italic> model the search space of a relation as a power set lattice. Most of such algorithms, (i.e., TANE, FUN, FD_Mine) use a level-wise approach to traversing the search space of a relation from the bottom-up (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>). They start by checking
                <sup>
                    <xref ref-type="other" rid="FN4">4</xref>
                </sup> for FDs that are singleton sets on the left-hand side and iteratively transition to candidates of greater cardinality.</p>
            <sec>
                <title>Performance</title>
                <p>
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic> (2015)</xref> released an experimental comparison of the aforementioned FD discovery algorithms. The seven algorithms were re-implemented in Java based on their original publications and applied to 17 datasets of various dimensions. They found that none of the algorithms are suited to yield the complete result set of FDs from a dataset consisting of 100 columns and 1 million rows (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>). Hence, it is a matter of discretion to choose the algorithm best fitting the dimensions of a dataset.</p>
                <p>The experimental results show that lattice traversal algorithms are the least memory efficient, since each 
                    <italic>k</italic>-level
                    <sup>
                        <xref ref-type="other" rid="FN5">5</xref>
                    </sup> can be a factor greater than the size of the previous level (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>). Difference- and agree-set algorithms and dependency induction algorithms perform favorably in memory experiments as a result of their operating directly on data and efficiently storing result sets. Lattice traversal algorithms scale poorly on tables with many columns (&#x2265; 14 columns) due to memory limits (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>).</p>
                <p>Lattice traversal algorithms are the most effective on datasets with many rows, because their validation method
                    <sup>
                        <xref ref-type="other" rid="FN6">6</xref>
                    </sup> operates on attribute sets as opposed to data (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>). This puts such algorithms in a special position to rule mine clinical and demographic record datasets, which often consist of long and narrow sets of participant records. Difference- and agree-set algorithms and dependency induction algorithms commonly reach time limits when applied to datasets of these dimensions (&gt; 100,000 rows) (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>).</p>
            </sec>
            <sec>
                <title>Lattice traversal algorithms</title>
                <p>Lattice traversal algorithms iterate through 
                    <italic>k</italic>-levels represented in a power set lattice. If the lattice is traversed from the bottom-up, we say the algorithm is 
                    <italic>level-wise</italic>.</p>
                <p id="S4">
                    <bold>Definition 5.</bold> Let 
                    <italic>X</italic>
                    <sub>1</sub>, 
                    <italic>X</italic>
                    <sub>2</sub>,&#x2026;, 
                    <italic>X
                        <sub>k</sub>
                    </italic>, 
                    <italic>X
                        <sub>k</sub>
                    </italic>
                    <sub>+1</sub> be (
                    <italic>k</italic> + 1) attributes over a database 
                    <italic>D</italic>. If 
                    <italic>X</italic>
                    <sub>1</sub>
                    <italic>X</italic>
                    <sub>2</sub>&#x2026; 
                    <italic>X
                        <sub>k</sub>
                    </italic> &#x2192; 
                    <italic>X
                        <sub>k</sub>
                    </italic>
                    <sub>+1</sub> is an FD with 
                    <italic>k</italic> attributes on its left hand side, then it is called a 
                    <italic>k-level</italic> FD (
                    <xref ref-type="bibr" rid="ref-3">Yao 
                        <italic>et al.</italic>, 2002</xref>).</p>
                <p>The search space for FDs is reduced at the end of each iteration using pruning rules. 
                    <italic>Pruning rules</italic> check the validity of candidates not yet checked with FDs already discovered and those inferred from Armstrong&#x2019;s Axioms (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). After a search space is pruned, an 
                    <italic>Apriori_Gen</italic> principle generates 
                    <italic>k</italic>-level candidates with the (
                    <italic>k</italic> &#x2013; 1)-level candidates that were not pruned (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
                <p>
                    <bold>Apriori_Gen</bold>:</p>
                <list list-type="bullet">
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>oneUp</italic>: generates all possible candidates in 
                            <italic>C
                                <sub>k</sub>
                            </italic> from those in 
                            <italic>C
                                <sub>k</sub>
                            </italic>
                            <sub>&#x2013;1</sub>.</p>
                    </list-item>
                    <list-item>
                        <label>&#x2013;</label>
                        <p>
                            <italic>oneDown</italic>: generates all possible candidates in 
                            <italic>C
                                <sub>k</sub>
                            </italic>
                            <sub>&#x2013;1</sub> from those in 
                            <italic>C
                                <sub>k</sub>
                            </italic>.</p>
                    </list-item>
                </list>
                <p>Level-wise lattice traversal algorithms stop iterating after all candidates in a search space are pruned. In this case, 
                    <italic>Apriori_Gen</italic> generates the null set &#x2205; raising a flag for the algorithm to terminate. This has the effect of shortening runtime to the degree that FDs are discovered and others are inferred.</p>
            </sec>
            <sec>
                <title>Tane</title>
                <p>The level-wise lattice traversal algorithms TANE, FUN, and FD_Mine differ in terms of pruning rules. FUN and FD_Mine expand on the pruning rules of TANE. Released by 
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic> (1999)</xref>, TANE prunes a search space on the basis that only minimal and non-trivial
                    <sup>
                        <xref ref-type="other" rid="FN7">7</xref>
                    </sup> FDs need be checked. TANE restricts the right-hand side candidates 
                    <italic>C</italic>
                    <sup>+</sup> for each attribute combination 
                    <italic>X</italic> to the set</p>
                <p>
                    <disp-formula>
                        <mml:math display="block" id="math6">
                            <mml:mrow>
                                <mml:msup>
                                    <mml:mi>C</mml:mi>
                                    <mml:mo>+</mml:mo>
                                </mml:msup>
                                <mml:mo stretchy="false">(</mml:mo>
                                <mml:mi>X</mml:mi>
                                <mml:mo stretchy="false">)</mml:mo>
                                <mml:mo>=</mml:mo>
                                <mml:mrow>
                                    <mml:mo>{</mml:mo>
                                    <mml:mrow>
                                        <mml:mi>A</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mi>R</mml:mi>
                                        <mml:mo>|</mml:mo>
                                        <mml:mo>&#x2200;</mml:mo>
                                        <mml:mi>B</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mi>X</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mo>:</mml:mo>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>X</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mo>\</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mrow>
                                            <mml:mo>{</mml:mo>
                                            <mml:mrow>
                                                <mml:mi>A</mml:mi>
                                                <mml:mo>,</mml:mo>
                                                <mml:mi>B</mml:mi>
                                            </mml:mrow>
                                            <mml:mo>}</mml:mo>
                                        </mml:mrow>
                                        <mml:mo>&#x2192;</mml:mo>
                                        <mml:mi>B</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>does</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>not</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>hold</mml:mtext>
                                    </mml:mrow>
                                    <mml:mo>}</mml:mo>
                                </mml:mrow>
                                <mml:mo>,</mml:mo>
                            </mml:mrow>
                        </mml:math>
                    </disp-formula>
                </p>
                <p>which contains all the attributes that the set 
                    <italic>X</italic> may still functionally determine (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>). The set 
                    <italic>C</italic>
                    <sup>+</sup> is used in the following pruning rules (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>).</p>
                <p>&#x2022;&#x00a0;&#x00a0;&#x00a0;
                    <bold>Minimality pruning:</bold> If an FD 
                    <italic>X</italic> \ 
                    <italic>A</italic> &#x2192; 
                    <italic>A</italic> holds, 
                    <italic>A</italic> and all 
                    <italic>B</italic> &#x2208; 
                    <italic>C</italic>
                    <sup>+</sup> (
                    <italic>X</italic>) \ 
                    <italic>X</italic> can be removed from 
                    <italic>C</italic>
                    <sup>+</sup> (
                    <italic>X</italic>).</p>
                <p>&#x2022;&#x00a0;&#x00a0;&#x00a0;
                    <bold>Right-hand side pruning:</bold> If 
                    <italic>C</italic>
                    <sup>+</sup> (
                    <italic>X</italic>) = &#x2205;, the attribute combination 
                    <italic>X</italic> can be pruned from the lattice, as there are no more right-hand side candidates for a minimal FD.</p>
                <p>&#x2022;&#x00a0;&#x00a0;&#x00a0;
                    <bold>Key pruning:</bold> If the attribute combination 
                    <italic>X</italic> is a key, it can be pruned from the lattice.</p>
                <p>Key pruning implies that all supersets of a key, i.e., 
                    <italic>super keys</italic>, can be removed, since they are by definition non-minimal (
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic>, 1999</xref>).</p>
            </sec>
        </sec>
        <sec>
            <title>FD_Mine</title>
            <p>Like TANE and FUN, FD_Mine is structured around the level-wise lattice traversal approach and the aforementioned pruning rules. Unlike the other two algorithms, FD_Mine, authored by 
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al.</italic> (2002)</xref>, uses the concept of equivalence as means to more exhaustively prune the search space of a candidate (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>). Informally, attribute sets are equivalent if and only if they are functionally dependent on each other (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>).</p>
            <p>The proofs demonstrating that no useful information is lost in pruning candidates from equivalent attribute sets are reproduced in this section and were originally developed by 
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton (2008)</xref>. The equivalence pruning method can be derived directly from Armstrong&#x2019;s Axioms.</p>
            <p>
                <bold>Definition 6.</bold> Let 
                <italic>X</italic> and 
                <italic>Y</italic> be candidates over a dataset 
                <italic>D</italic>. If 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic> and 
                <italic>Y</italic> &#x2192; 
                <italic>X</italic> hold, then we say that 
                <italic>X</italic> and 
                <italic>Y</italic> are an 
                <italic>equivalence</italic> and denote it as 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic>.</p>
            <p>After a 
                <italic>k</italic>-level is fully validated, i.e., each 
                <italic>k</italic>-level candidate is checked, FD_Mine determines equivalent attribute sets using the FDs already discovered.</p>
            <p id="s2">
                <bold>Theorem 2.</bold> Let 
                <italic>X</italic>, 
                <italic>Y</italic> &#x2286; 
                <italic>U</italic>. If 
                <italic>Y</italic> &#x2286; 
                <italic>X</italic>
                <sup>+</sup> and 
                <italic>X</italic> &#x2286; 
                <italic>Y</italic>
                <sup>+</sup>, then 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>
                <italic>Proof.</italic> Since 
                <italic>X</italic> &#x2192; 
                <italic>X</italic>
                <sup>+</sup> and 
                <italic>Y</italic> &#x2286; 
                <italic>X</italic>
                <sup>+</sup>, Decomposition implies that 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic>. By a similar argument, 
                <italic>Y</italic> &#x2192; 
                <italic>X</italic> holds. Because 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic> and 
                <italic>Y</italic> &#x2192; 
                <italic>X</italic>, we have by definition that 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> holds.</p>
            <p>
                <xref ref-type="other" rid="L3">Lemma 3</xref> and 
                <xref ref-type="other" rid="L4">Lemma 4</xref> are derived from Armstrong&#x2019;s Axioms with the assumption of the equivalence 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic>.</p>
            <p id="L3">
                <bold>Lemma 3.</bold> Let 
                <italic>W</italic>,
                <italic>X</italic>,
                <italic>Y</italic>,
                <italic>Y</italic>',
                <italic>Z</italic> &#x2286; 
                <italic>U</italic> and 
                <italic>Y</italic> &#x2286; 
                <italic>Y</italic>'. If 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> and 
                <italic>XW</italic> &#x2192; 
                <italic>Z</italic>, then 
                <italic>Y</italic>'
                <italic>W</italic> &#x2192; 
                <italic>Z</italic> (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>
                <italic>Proof.</italic> Suppose that 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> and 
                <italic>XW</italic> &#x2192; 
                <italic>Z</italic>. This implies that 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic>. By Augmentation, 
                <italic>YW</italic> &#x2192; 
                <italic>XW</italic>. By Transitivity, 
                <italic>YW</italic> &#x2192; 
                <italic>XW</italic> and 
                <italic>XW</italic> &#x2192; 
                <italic>Z</italic> give that 
                <italic>YW</italic> &#x2192; 
                <italic>Z</italic>. By Augmentation, 
                <italic>Y</italic>' \ 
                <italic>Y</italic> can be added to both sides of 
                <italic>YW</italic> &#x2192; 
                <italic>Z</italic> to give that 
                <italic>YW</italic>(
                <italic>Y</italic>' \ 
                <italic>Y</italic>) &#x2192; 
                <italic>Z</italic>(
                <italic>Y</italic>' \ 
                <italic>Y</italic>). By 
                <italic>Y</italic> &#x2282; 
                <italic>Y</italic>', we know that 
                <italic>Y</italic>'
                <italic>W</italic> &#x2192; 
                <italic>Z</italic>(
                <italic>Y</italic>' \ 
                <italic>Y</italic>). Then, by Decomposition, 
                <italic>Y</italic>'
                <italic>W</italic> &#x2192; 
                <italic>Z</italic>.</p>
            <p id="L4">
                <bold>Lemma 4.</bold> Let 
                <italic>W</italic>,
                <italic>X</italic>,
                <italic>Y</italic>,
                <italic>Z</italic> &#x2286; 
                <italic>U</italic>. If 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> and 
                <italic>WZ</italic> &#x2192; 
                <italic>X</italic>, then 
                <italic>WZ</italic> &#x2192; 
                <italic>Y</italic> (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>
                <italic>Proof.</italic> By 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic>, we know that 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic>. By Transitivity, 
                <italic>WZ</italic> &#x2192; 
                <italic>X</italic> and 
                <italic>X</italic> &#x2192; 
                <italic>Y</italic> imply 
                <italic>WZ</italic> &#x2192; 
                <italic>Y</italic>.</p>
            <p>
                <xref ref-type="other" rid="s2">Theorem 2</xref> checks attribute sets 
                <italic>X</italic> and 
                <italic>Y</italic> for the equivalence 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic>. FD_Mine assumes that the attribute set 
                <italic>Y</italic> is generated before 
                <italic>X</italic>. By 
                <xref ref-type="other" rid="L3">Lemma 3</xref> and 
                <xref ref-type="other" rid="L4">Lemma 4</xref>, we know that for equivalence 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic>, no further attribute sets 
                <italic>Z</italic> such that 
                <italic>Y</italic> &#x2286; 
                <italic>Z</italic> need be checked (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). Hence, 
                <italic>Y</italic> is deleted as a result of the following pruning rule.</p>
            <p>&#x2022;&#x00a0;&#x00a0;&#x00a0;
                <bold>Equivalence pruning:</bold> If 
                <italic>X</italic> &#x2194; 
                <italic>Y</italic> is satisfied by relation 
                <italic>r</italic>(
                <italic>U</italic>), then candidate 
                <italic>Y</italic> can be deleted. (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>Exploiting the equivalence pruning method leaves FD_Mine in a more aggressive position to prune candidates than TANE. This offers an advantage in terms of runtime and memory behavior (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al</italic>., 2002</xref>).</p>
            <sec>
                <title>Non-minimal FDs</title>
                <p>The pseudo-code proposed in the second version of FD_Mine (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>) will under certain circumstances output non-minimal FDs (
                    <xref ref-type="bibr" rid="ref-6">Papenbrock 
                        <italic>et al.</italic>, 2015</xref>). FD_Mine references an 
                    <italic>Apriori_Gen</italic> method (
                    <xref ref-type="bibr" rid="ref-8">Agrawal 
                        <italic>et al.</italic>, 1996</xref>) stating that for each pair of candidates 
                    <italic>p</italic>, 
                    <italic>q</italic> &#x2208; 
                    <italic>C
                        <sub>k</sub>
                    </italic>
                    <sub>&#x2013;1</sub> the set 
                    <italic>p</italic> &#x222a; 
                    <italic>q</italic> is to be placed in 
                    <italic>C
                        <sub>k</sub>
                    </italic> if 
                    <bold>card</bold>(
                    <italic>p</italic> &#x222a; 
                    <italic>q</italic>) = 
                    <italic>k</italic>. 
                    <xref ref-type="other" rid="E1">Example 1</xref> shows that the 
                    <italic>Apriori_Gen</italic> method referenced and utilized by FD_Mine can violate minimality pruning by checking supersets that need not be checked. 
                    <xref ref-type="fig" rid="f2">Figure 2</xref> gives the power set lattice of the relation described in 
                    <xref ref-type="other" rid="E1">Example 1</xref> pruned by FD_Mine.</p>
                <fig fig-type="figure" id="f2" position="float">
                    <label>Figure 2. </label>
                    <caption>
                        <title>A pruned power set lattice.</title>
                        <p>FD_Mine deletes the candidates 
                            <italic>ABC</italic>, 
                            <italic>ABE</italic>, and 
                            <italic>ABD</italic> (red ovals) as a result of finding the candidate key 
                            <italic>AB</italic> (blue hexagon). It generates supersets of 
                            <italic>AB</italic> (yellow rectangles) at the next level.</p>
                    </caption>
                    <graphic xlink:href="https://f1000researchdata.s3.amazonaws.com/manuscripts/21548/1c0b8850-e38b-4aaf-9994-43df524e4fe5_figure2.gif"/>
                </fig>
                <p id="E1">
                    <bold>Example 1.</bold> Let 
                    <italic>r</italic>(
                    <italic>U</italic>) be a relation such that 
                    <italic>U</italic> = {
                    <italic>A</italic>,
                    <italic>B</italic>,
                    <italic>C</italic>,
                    <italic>D</italic>,
                    <italic>E</italic>}. Suppose that 
                    <italic>AB</italic> is a key and that there are no other FDs in 
                    <italic>r</italic>(
                    <italic>U</italic>). Since 
                    <italic>AB</italic> is a key, we know by definition that 
                    <italic>AB</italic> &#x222a; 
                    <italic>AB</italic>* = 
                    <italic>U</italic>. Provided this and that there are no other FDs in 
                    <italic>r</italic>(
                    <italic>U</italic>), the candidates 
                    <italic>ABC</italic>, 
                    <italic>ABD</italic> and 
                    <italic>ABE</italic> are deleted from 
                    <italic>C</italic>
                    <sub>3</sub>, and so 
                    <italic>C</italic>
                    <sub>3</sub> = 
                    <italic>Prune</italic>(
                    <italic>Apriori</italic>_
                    <italic>Gen</italic>(
                    <italic>C</italic>
                    <sub>2</sub>)) = {
                    <italic>ACE</italic>, 
                    <italic>BCE</italic>, 
                    <italic>ACD</italic>, 
                    <italic>BCD</italic>, 
                    <italic>ADE</italic>, 
                    <italic>CDE</italic>, 
                    <italic>BDE</italic>}
                    <sup>
                        <xref ref-type="other" rid="FN8">8</xref>
                    </sup>. Then, 
                    <italic>C</italic>
                    <sub>4</sub> = {
                    <italic>ABCD</italic>, 
                    <italic>ABCE</italic>, 
                    <italic>ACDE</italic>, 
                    <italic>ABDE</italic>, 
                    <italic>BCDE</italic>}. Because it must be that 
                    <italic>AB</italic>* = {
                    <italic>C</italic>, 
                    <italic>D</italic>, 
                    <italic>E</italic>}, the algorithm validates the FDs 
                    <italic>ABCD</italic> &#x2192; 
                    <italic>E</italic>, 
                    <italic>ABCE</italic> &#x2192; 
                    <italic>D</italic>, and 
                    <italic>ABDE</italic> &#x2192; 
                    <italic>C</italic>. Since 
                    <italic>E</italic>, for example, is functionally dependent on the proper subset 
                    <italic>AB</italic> &#x2286; 
                    <italic>ABCD</italic>, 
                    <italic>ABCD</italic> &#x2192; 
                    <italic>E</italic> is non-minimal.</p>
                <p>The 
                    <italic>Apriori_Gen</italic> principle presented in TANE (
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic>, 1999</xref>) more effectively generates candidate level 
                    <italic>C
                        <sub>k</sub>
                    </italic>
                    <sub>+1</sub> from 
                    <italic>C
                        <sub>k</sub>
                    </italic>. It requires that 
                    <italic>C
                        <sub>k</sub>
                    </italic>
                    <sub>+1</sub> only contains the attribute sets of size 
                    <italic>k</italic> + 1 which have all their subsets of size 
                    <italic>k</italic> in 
                    <italic>C
                        <sub>k</sub>
                    </italic> (
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic>, 1999</xref>); i.e.,</p>
                <p>
                    <disp-formula>
                        <mml:math display="block" id="math1">
                            <mml:mrow>
                                <mml:msub>
                                    <mml:mi>C</mml:mi>
                                    <mml:mrow>
                                        <mml:mi>k</mml:mi>
                                        <mml:mo>+</mml:mo>
                                        <mml:mtext>1</mml:mtext>
                                    </mml:mrow>
                                </mml:msub>
                                <mml:mo>=</mml:mo>
                                <mml:mrow>
                                    <mml:mo>{</mml:mo>
                                    <mml:mrow>
                                        <mml:mi>X</mml:mi>
                                        <mml:mo>|</mml:mo>
                                        <mml:mtext mathvariant="bold">card</mml:mtext>
                                        <mml:mtext>(</mml:mtext>
                                        <mml:mi>X</mml:mi>
                                        <mml:mtext>)</mml:mtext>
                                        <mml:mo>=</mml:mo>
                                        <mml:mi>k</mml:mi>
                                        <mml:mo>+</mml:mo>
                                        <mml:mn>1</mml:mn>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>and</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>for</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>all</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>&#x03d2;</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>with</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>&#x03d2;</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mo>&#x2286;</mml:mo>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>X</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>and</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext mathvariant="bold">card</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>(</mml:mtext>
                                        <mml:mi>&#x03d2;</mml:mi>
                                        <mml:mtext>)</mml:mtext>
                                        <mml:mo>=</mml:mo>
                                        <mml:mi>k</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>we</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>have</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>&#x03d2;</mml:mi>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mspace width="0.3em"/>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                    </mml:mrow>
                                    <mml:mo>}</mml:mo>
                                </mml:mrow>
                                <mml:mo>&#x22c5;</mml:mo>
                            </mml:mrow>
                        </mml:math>
                    </disp-formula>
                </p>
                <p>In reference to 
                    <xref ref-type="other" rid="E1">Example 1</xref>, this method does not insert the candidate 
                    <italic>ABCD</italic> in 
                    <italic>C</italic>
                    <sub>4</sub>, without loss of generality, because 
                    <italic>ABC</italic> &#x2286; 
                    <italic>ABCD</italic> but 
                    <italic>ABC</italic> &#x2209; 
                    <italic>C</italic>
                    <sub>3</sub>. Thus, the non-minimal FD 
                    <italic>ABCD</italic> &#x2192; 
                    <italic>E</italic> is not checked.</p>
                <p>
                    <bold>Prune</bold>(
                    <italic>C
                        <sub>k</sub>
                    </italic>, 
                    <italic>E</italic>, 
                    <italic>Closure</italic>)
                    <sup>
                        <xref ref-type="other" rid="FN9">9</xref>&#x2013;
                        <xref ref-type="other" rid="FN11">11</xref>
                    </sup>
                </p>
                <p>
                    <inline-formula>
                        <mml:math display="inline" id="math2">
                            <mml:mtable columnalign="left">
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>01</mml:mn>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>for each</mml:mtext>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mi>S</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                        <mml:mtext>:</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>02</mml:mn>
                                        <mml:mspace width="2.2em"/>
                                        <mml:mtext>for each</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mi>X</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mi>o</mml:mi>
                                        <mml:mi>n</mml:mi>
                                        <mml:mi>e</mml:mi>
                                        <mml:mi>D</mml:mi>
                                        <mml:mi>o</mml:mi>
                                        <mml:mi>w</mml:mi>
                                        <mml:mi>n</mml:mi>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mo stretchy="false">[</mml:mo>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                        <mml:mo stretchy="false">]</mml:mo>
                                        <mml:mtext>:</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>03</mml:mn>
                                        <mml:mspace width="5.6em"/>
                                        <mml:mtext>if</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mo stretchy="false">(</mml:mo>
                                        <mml:mi>X</mml:mi>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mo>&#x2282;</mml:mo>
                                        <mml:mi>S</mml:mi>
                                        <mml:mo stretchy="false">)</mml:mo>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>then:</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mtext>04</mml:mtext>
                                        <mml:mspace width="9em"/>
                                        <mml:mtext>if</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mo stretchy="false">(</mml:mo>
                                        <mml:mi>X</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mo>{</mml:mo>
                                        <mml:mi>Z</mml:mi>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mo>|</mml:mo>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mi>&#x03d2;</mml:mi>
                                        <mml:mo>&#x2194;</mml:mo>
                                        <mml:mi>Z</mml:mi>
                                        <mml:mo>&#x2208;</mml:mo>
                                        <mml:mi>E</mml:mi>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mo>}</mml:mo>
                                        <mml:mspace width="0.1em"/>
                                        <mml:mo stretchy="false">)</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>then:</mml:mtext>
                                        <mml:mspace width="0.5em"/>
                                        <mml:mo>#</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>Pruning rule 1</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mtext>05</mml:mtext>
                                        <mml:mspace width="12em"/>
                                        <mml:mtext>delete </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>S</mml:mi>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>from </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mtext>06</mml:mtext>
                                        <mml:mspace width="9em"/>
                                        <mml:mtext>if</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>S</mml:mi>
                                        <mml:mo>&#x2282;</mml:mo>
                                        <mml:msup>
                                            <mml:mi>X</mml:mi>
                                            <mml:mo>+</mml:mo>
                                        </mml:msup>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>then:</mml:mtext>
                                        <mml:mspace width="7em"/>
                                        <mml:mo>#</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>Pruning rule 2</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>07</mml:mn>
                                        <mml:mspace width="12em"/>
                                        <mml:mtext>delete </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>S</mml:mi>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>from </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>08</mml:mn>
                                        <mml:mspace width="9em"/>
                                        <mml:msup>
                                            <mml:mi>S</mml:mi>
                                            <mml:mo>+</mml:mo>
                                        </mml:msup>
                                        <mml:mo>=</mml:mo>
                                        <mml:msup>
                                            <mml:mi>S</mml:mi>
                                            <mml:mo>+</mml:mo>
                                        </mml:msup>
                                        <mml:mo>&#x222a;</mml:mo>
                                        <mml:msup>
                                            <mml:mi>X</mml:mi>
                                            <mml:mo>*</mml:mo>
                                        </mml:msup>
                                        <mml:mspace width="7.7em"/>
                                        <mml:mo>#</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>Pruning rule 3</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mtext>09</mml:mtext>
                                        <mml:mspace width="9em"/>
                                        <mml:mtext>if</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>U</mml:mi>
                                        <mml:mo>==</mml:mo>
                                        <mml:msup>
                                            <mml:mi>S</mml:mi>
                                            <mml:mo>+</mml:mo>
                                        </mml:msup>
                                        <mml:mspace width="0.3em"/>
                                        <mml:mtext>then:</mml:mtext>
                                        <mml:mspace width="6.3em"/>
                                        <mml:mo>#</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>Pruning rule 4</mml:mtext>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mtext>10</mml:mtext>
                                        <mml:mspace width="12em"/>
                                        <mml:mtext>delete </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>S</mml:mi>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>from </mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                    </mml:mtd>
                                </mml:mtr>
                                <mml:mtr>
                                    <mml:mtd>
                                        <mml:mn>11</mml:mn>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mtext>return</mml:mtext>
                                        <mml:mspace width="0.2em"/>
                                        <mml:msub>
                                            <mml:mi>C</mml:mi>
                                            <mml:mi>k</mml:mi>
                                        </mml:msub>
                                        <mml:mo>,</mml:mo>
                                        <mml:mspace width="0.2em"/>
                                        <mml:mi>C</mml:mi>
                                        <mml:mi>l</mml:mi>
                                        <mml:mi>o</mml:mi>
                                        <mml:mi>s</mml:mi>
                                        <mml:mi>u</mml:mi>
                                        <mml:mi>r</mml:mi>
                                        <mml:mi>e</mml:mi>
                                        <mml:mo>;</mml:mo>
                                    </mml:mtd>
                                </mml:mtr>
                            </mml:mtable>
                        </mml:math>
                    </inline-formula>
                </p>
                <p>FD_Mine will under the circumstance described in 
                    <xref ref-type="other" rid="E1">Example 1</xref> set closure values incorrectly. In line 2, FD_Mine iterates through 
                    <italic>C
                        <sub>k</sub>
                    </italic>
                    <sub>&#x2013;1</sub>, as opposed to 
                    <italic>oneDown</italic> [
                    <italic>C
                        <sub>k</sub>
                    </italic>], which can cause the 
                    <italic>Prune</italic>() function to ignore setting the closure values of certain candidates. In 
                    <xref ref-type="other" rid="E1">Example 1</xref>, FD_Mine does not accurately set the closure 
                    <italic>ABCD</italic>* to 
                    <italic>E</italic>, since 
                    <italic>E</italic> is not saved to the closure values of the candidates 
                    <italic>ACD</italic>, 
                    <italic>BCD</italic> &#x2286; 
                    <italic>ABCD</italic> at the previous level. Iterating through 
                    <italic>oneDown</italic> [
                    <italic>C
                        <sub>k</sub>
                    </italic>] sets the closure of a candidate to the union of the closure values of its proper subsets, so that the closure values of deleted candidates are not lost among their supersets.</p>
                <p>Properly assigned closure values can allow the algorithm to avoid checking many non-minimal FDs. This is because the 
                    <italic>ObtainFDs</italic> module, i.e., the validation method, only checks
                    <sup>
                        <xref ref-type="other" rid="FN12">12</xref>
                    </sup> the right-hand side attributes 
                    <italic>v
                        <sub>i</sub>
                    </italic> for which 
                    <italic>v
                        <sub>i</sub>
                    </italic> &#x2208; 
                    <italic>U</italic> \ 
                    <italic>X</italic>
                    <sup>+</sup> (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). Hence, provided that Pruning rule 3 asserts the equality 
                    <italic>ABCD</italic>* = 
                    <italic>E</italic>, 
                    <italic>ABCD</italic> &#x2192; 
                    <italic>E</italic> need not be checked.</p>
            </sec>
        </sec>
        <sec>
            <title>Operation</title>
            <p>FDTool (
                <xref ref-type="bibr" rid="ref-11">Buranosky, 2018</xref>) is a command line Python application executed with the following statement: 
                <monospace>$ fdtool /path/to/file</monospace>
                <sup>
                    <xref ref-type="other" rid="FN13">13</xref>
                </sup>. For Windows users, this is to be run from the working directory of 
                <monospace>fdtool.exe</monospace>, which will likely be 
                <monospace>C:\Python27\Scripts</monospace> for those installing with 
                <monospace>pip install fdtool</monospace>. For other systems, installation automatically inserts the file path to the fdtool command in the PATH variable. 
                <monospace>/path/to/file</monospace> is the absolute or relative path to a .txt, .csv, or .pkl file containing a tabular dataset. If the data file has the extension .txt or .csv, FDTool detects the following separators: comma (
                <monospace>&#x2018;,&#x2019;</monospace>), bar (
                <monospace>&#x2018;|&#x2019;</monospace>), semicolon (
                <monospace>&#x2018;;&#x2019;</monospace>), colon (
                <monospace>&#x2018;:&#x2019;</monospace>), and tilde (
                <monospace>&#x2018;&#x223c;&#x2019;</monospace>). The data is read in as a Pandas data frame
                <sub>14</sub>.</p>
            <p>Dependencies:</p>
            <list list-type="bullet">
                <list-item>
                    <label>1.</label>
                    <p>Python2 (
                        <ext-link ext-link-type="uri" xlink:href="https://www.python.org/">https://www.python.org/</ext-link>), recommended version 2.7.8 or later.</p>
                </list-item>
                <list-item>
                    <label>2.</label>
                    <p>Pandas data analysis library (
                        <ext-link ext-link-type="uri" xlink:href="https://pandas.pydata.org/">https://pandas.pydata.org/</ext-link>) via: pip install pandas.</p>
                </list-item>
            </list>
            <p>FDTool provides the user with the minimal FDs, equivalent attribute sets and candidate keys mined from a dataset. This is given with the time (s) it takes for the code to terminate (after reading in data), the row count and attribute count of the data, the number of FDs and equivalent attribute sets found, and the number of FDs checked. This is printed on the terminal after the code is executed as shown in 
                <xref ref-type="fig" rid="f3">Figure 3</xref>. The information is saved to a .FD_Info.txt file.</p>
            <fig fig-type="figure" id="f3" position="float">
                <label>Figure 3. </label>
                <caption>
                    <title>Printed output of FDTool.exe.</title>
                </caption>
                <graphic xlink:href="https://f1000researchdata.s3.amazonaws.com/manuscripts/21548/1c0b8850-e38b-4aaf-9994-43df524e4fe5_figure3.gif"/>
            </fig>
            <p>
                <xref ref-type="fig" rid="f3">Figure 3</xref> shows the printed output of FDTool.exe applied to the contents of 
                <xref ref-type="table" rid="T1">Table 1</xref>. The output file 
                <ext-link ext-link-type="uri" xlink:href="https://raw.githubusercontent.com/USEPA/FDTool/master/data/output/Table1.FD_Info.txt">Table1. FD_Info.txt</ext-link> is saved to the user&#x2019;s current working directory.</p>
            <table-wrap id="T1" position="anchor">
                <label>Table 1. </label>
                <caption>
                    <title>Example dataset.</title>
                </caption>
                <table content-type="article-table" frame="hsides">
                    <thead>
                        <tr>
                            <th align="left">A</th>
                            <th align="left">B</th>
                            <th align="left">C</th>
                            <th align="left">D</th>
                            <th align="left">E</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td align="left">0</td>
                            <td align="left">0</td>
                            <td align="left">0</td>
                            <td align="left">2</td>
                            <td align="left">0</td>
                        </tr>
                        <tr>
                            <td align="left">0</td>
                            <td align="left">1</td>
                            <td align="left">0</td>
                            <td align="left">2</td>
                            <td align="left">0</td>
                        </tr>
                        <tr>
                            <td align="left">0</td>
                            <td align="left">2</td>
                            <td align="left">0</td>
                            <td align="left">2</td>
                            <td align="left">2</td>
                        </tr>
                        <tr>
                            <td align="left">0</td>
                            <td align="left">3</td>
                            <td align="left">1</td>
                            <td align="left">2</td>
                            <td align="left">0</td>
                        </tr>
                        <tr>
                            <td align="left">4</td>
                            <td align="left">1</td>
                            <td align="left">1</td>
                            <td align="left">1</td>
                            <td align="left">4</td>
                        </tr>
                        <tr>
                            <td align="left">4</td>
                            <td align="left">3</td>
                            <td align="left">1</td>
                            <td align="left">1</td>
                            <td align="left">2</td>
                        </tr>
                        <tr>
                            <td align="left">0</td>
                            <td align="left">0</td>
                            <td align="left">1</td>
                            <td align="left">2</td>
                            <td align="left">0</td>
                        </tr>
                    </tbody>
                </table>
            </table-wrap>
        </sec>
        <sec>
            <title>Implementation</title>
            <p>FDTool is a Python based re-implementation of the FD_Mine algorithm with additional features added to automate typical processes in database architecture. FD_Mine was published in two papers with more detail given to the scientific concepts used in algorithms of its kind (
                <xref ref-type="bibr" rid="ref-3">Yao 
                    <italic>et al</italic>., 2002</xref>; 
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). The two versions of FD_Mine were released with different structures but make use of the same theoretical foundation (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>), which is fully supported in mathematical proofs of the pruning rules used (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). FDTool was coded
                <sup>
                    <xref ref-type="other" rid="FN15">15</xref>
                </sup> with special attention given to the pseudo-code presented in the second version of FD_Mine (
                <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>).</p>
            <p>The Python script 
                <monospace>dbschema.py</monospace> in 
                <monospace>FDTool/fdtool/modules/dbschema</monospace> is taken from 
                <italic>dbschemacmd</italic> (
                <ext-link ext-link-type="uri" xlink:href="https://www.elstel.org/database/dbschemacmd.html.en">https://www.elstel.org/database/dbschemacmd.html.en</ext-link>): a tool for database schema normalization working on functional dependencies (
                <xref ref-type="bibr" rid="ref-9">Elmasri &amp; Navathe, 2011</xref>). It is used to take sets of FDs and infer candidate keys from them. The operation first assigns the left-hand side attribute combinations of a set of FDs to dictionary keys and their closures to the corresponding values. It then reduces the set of FDs to a minimum coverage
                <sup>
                    <xref ref-type="other" rid="FN16">16</xref>
                </sup>. Candidate keys are assembled using the minimum coverage and closure structure by adding attributes to key candidates until each minimal attribute set X for which 
                <italic>X</italic>
                <sup>+</sup> = 
                <italic>U</italic> is found. Details on the dbschema operations are described in 
                <monospace>FDTool/fdtool/modules/dbschema/Docs</monospace>.</p>
        </sec>
        <sec>
            <title>Use cases</title>
            <p>FDTool was initially created to help decompose datasets of medical records as part of Clinical Archived Records research for Environmental Studies (CARES). CARES currently contains 13 datasets obtained from the medical software firms Epic and Legacy. The attribute count in this database ranges from 4 to 18; the row count ranges from 42,369 to 8,201,636.</p>
            <sec>
                <title>Experimental results</title>
                <p>To limit the strain on computational resources, FDTool has a built in time limit of 4 hours. FDTool reaches this preset limit (triggering program termination) when applied to the PatientDemographics dataset (42,369 rows &#x00d7; 18 columns) and the EpicVitals_TobaccoAlcOnly dataset (896,962 rows &#x00d7; 18 columns). The remaining 11 CARES datasets are given in 
                    <xref ref-type="table" rid="T2">Table 2</xref>
                    <sup>
                        <xref ref-type="other" rid="FN17">17</xref>
                    </sup>.</p>
                <table-wrap id="T2" position="anchor">
                    <label>Table 2. </label>
                    <caption>
                        <title>Experimental results of FDTool on 11 CARES datasets, which terminate in less than 4 hours (preset limit).</title>
                    </caption>
                    <table content-type="article-table" frame="hsides">
                        <thead>
                            <tr>
                                <th align="left">Dataset Name</th>
                                <th align="center">Attribute Count</th>
                                <th align="center">Row Count</th>
                                <th align="center">No. of FDs checked</th>
                                <th align="center">No. of FDs
                                    <break/>found</th>
                                <th align="center">No. of
                                    <break/>Equivalences</th>
                                <th align="center">Time (s)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td align="left">AllDxs</td>
                                <td align="center">7</td>
                                <td align="center">8,201,686</td>
                                <td align="center">112</td>
                                <td align="center">7</td>
                                <td align="center">1</td>
                                <td align="right">577.9</td>
                            </tr>
                            <tr>
                                <td align="left">AllLabs</td>
                                <td align="center">10</td>
                                <td align="center">1,294,106</td>
                                <td align="center">818</td>
                                <td align="center">43</td>
                                <td align="center">4</td>
                                <td align="right">999.8</td>
                            </tr>
                            <tr>
                                <td align="left">AllVisits</td>
                                <td align="center">9</td>
                                <td align="center">2,019,117</td>
                                <td align="center">346</td>
                                <td align="center">44</td>
                                <td align="center">7</td>
                                <td align="right">804.1</td>
                            </tr>
                            <tr>
                                <td align="left">EpicMeds</td>
                                <td align="center">10</td>
                                <td align="center">1,281,731</td>
                                <td align="center">453</td>
                                <td align="center">26</td>
                                <td align="center">0</td>
                                <td align="right">551.9</td>
                            </tr>
                            <tr>
                                <td align="left">EpicVitals2015</td>
                                <td align="center">7</td>
                                <td align="center">1,246,303</td>
                                <td align="center">127</td>
                                <td align="center">2</td>
                                <td align="center">0</td>
                                <td align="right">86.5</td>
                            </tr>
                            <tr>
                                <td align="left">EpicVitals2016</td>
                                <td align="center">7</td>
                                <td align="center">988,327</td>
                                <td align="center">127</td>
                                <td align="center">2</td>
                                <td align="center">0</td>
                                <td align="right">63.0</td>
                            </tr>
                            <tr>
                                <td align="left">FamHx</td>
                                <td align="center">4</td>
                                <td align="center">93,725</td>
                                <td align="center">15</td>
                                <td align="center">0</td>
                                <td align="center">0</td>
                                <td align="right">0.7</td>
                            </tr>
                            <tr>
                                <td align="left">LegacyIPMeds</td>
                                <td align="center">8</td>
                                <td align="center">647,122</td>
                                <td align="center">79</td>
                                <td align="center">14</td>
                                <td align="center">1</td>
                                <td align="right">28.2</td>
                            </tr>
                            <tr>
                                <td align="left">LegacyOPMeds</td>
                                <td align="center">7</td>
                                <td align="center">740,616</td>
                                <td align="center">33</td>
                                <td align="center">18</td>
                                <td align="center">1</td>
                                <td align="right">7.7</td>
                            </tr>
                            <tr>
                                <td align="left">LegacyPayors</td>
                                <td align="center">4</td>
                                <td align="center">1,465,233</td>
                                <td align="center">15</td>
                                <td align="center">4</td>
                                <td align="center">1</td>
                                <td align="right">9.4</td>
                            </tr>
                            <tr>
                                <td align="left">LegacyVitals</td>
                                <td align="center">8</td>
                                <td align="center">1,453,927</td>
                                <td align="center">146</td>
                                <td align="center">7</td>
                                <td align="center">0</td>
                                <td align="right">134.4</td>
                            </tr>
                        </tbody>
                    </table>
                </table-wrap>
            </sec>
            <sec>
                <title>Experimental summary</title>
                <p>The results from 
                    <xref ref-type="table" rid="T2">Table 2</xref> show that runtime is primarily determined by the number of attributes in a dataset. For instance, the LegacyPayors dataset (1,465,233 rows &#x00d7; 4 columns) has slightly more rows (13% increase) but far fewer attributes (60% decrease) as compared to the AllLabs dataset (1,294,106 rows &#x00d7; 10 columns). The runtime of LegacyPayers (9.4 s.) is much less than that of AllLabs (999.8 s.), because AllLabs has many more arrows in its powerset lattice,</p>
                <p>
                    <disp-formula>
                        <mml:math display="block" id="math3">
                            <mml:mrow>
                                <mml:mi>n</mml:mi>
                                <mml:mi> </mml:mi>
                                <mml:mo>.</mml:mo>
                                <mml:mspace width="0.2em"/>
                                <mml:msup>
                                    <mml:mn>2</mml:mn>
                                    <mml:mrow>
                                        <mml:mi>n</mml:mi>
                                        <mml:mo>&#x2013;</mml:mo>
                                        <mml:mn>1</mml:mn>
                                    </mml:mrow>
                                </mml:msup>
                                <mml:mspace width="0.3em"/>
                                <mml:mo>&#x2013;</mml:mo>
                                <mml:mspace width="0.3em"/>
                                <mml:mi>n</mml:mi>
                                <mml:mspace width="0.2em"/>
                                <mml:mo>=</mml:mo>
                                <mml:mspace width="0.2em"/>
                                <mml:mn>10</mml:mn>
                                <mml:mspace width="0.3em"/>
                                <mml:mo>.</mml:mo>
                                <mml:mspace width="0.3em"/>
                                <mml:msup>
                                    <mml:mn>2</mml:mn>
                                    <mml:mrow>
                                        <mml:mn>10</mml:mn>
                                        <mml:mo>&#x2013;</mml:mo>
                                        <mml:mn>1</mml:mn>
                                    </mml:mrow>
                                </mml:msup>
                                <mml:mspace width="0.3em"/>
                                <mml:mo>&#x2013;</mml:mo>
                                <mml:mspace width="0.3em"/>
                                <mml:mn>10</mml:mn>
                                <mml:mspace width="0.2em"/>
                                <mml:mo>=</mml:mo>
                                <mml:mspace width="0.2em"/>
                                <mml:mn>5110</mml:mn>
                                <mml:mo>,</mml:mo>
                            </mml:mrow>
                        </mml:math>
                    </disp-formula>
                </p>
                <p>than does LegacyPayers (28). Hence, FDTool has more FDs to check when applied to AllLabs. It is clear that the attribute count of a dataset has a much greater effect on the runtime of FDTool than does row count.</p>
                <p>Many of the arrows in the powerset lattice of a candidate are pruned by FDTool. AllLabs has 5,110 arrows in its powerset lattice. However, FDTool only checks 818 FDs, as there are many inferred from the 43 FDs found. This follows from the 
                    <italic>Prune()</italic> function, which deletes many of the candidates to check partially as a result of mining 4 equivalent attribute sets. FDTool terminates after 5 
                    <italic>k</italic>-levels when applied to AllLabs.</p>
            </sec>
        </sec>
        <sec>
            <title>Future development</title>
            <p>We want to improve its performance so that FDTool is better equipped to handle datasets of different dimensions. Using the dependency induction algorithm FDEP, the reach of FDTool could be extended to datasets with fewer rows and more than 100 columns (
                <xref ref-type="bibr" rid="ref-6">Papenbrock 
                    <italic>et al.</italic>, 2015</xref>). This might also require upgrading the source code with multicore processing methods, such as a Java API, to reduce runtime and avoid reaching memory limits. A formal proof of the dbschema operations is also desired.</p>
            <p>Another goal is to increase the functionality provided by FDTool. This would mean implementing the pen and paper methods typically used to normalize relational schema and decompose tables. Our intent is to incorporate these changes in newer versions of FDTool, released at regular periods, so as to develop it as Python software that could automate much of what is done in the database design process.</p>
        </sec>
        <sec>
            <title>Data availability</title>
            <p>Zenodo: USEPA/FDTool: FDTool. 
                <ext-link ext-link-type="uri" xlink:href="https://doi.org/10.5281/zenodo.1442842">https://doi.org/10.5281/zenodo.1442842</ext-link>
                <sup>
                    <xref ref-type="other" rid="FN3">3</xref>
                </sup>.</p>
            <p>While the authors fully support the open dissemination of data for verification and replication purposes, CARES data cannot be released as it contains Protected Health Information. For the purpose of testing the runtime and memory behavior of FDTool, we have produced simulated copies of all 13 datasets in the CARES collection. These datasets are publically available in 
                <monospace>FDTool/data/input/CARES</monospace> as part of the FDTool repository and archived in the above Zenodo project. </p>
            <p>Data are available under the terms of the 
                <ext-link ext-link-type="uri" xlink:href="https://creativecommons.org/licenses/by/4.0/legalcode">Creative Commons Attribution 4.0 International license</ext-link> (CC-BY 4.0).</p>
        </sec>
        <sec>
            <title>Software availability</title>
            <p>
                <bold>FDTool is available from the Python Package Index:</bold> 
                <ext-link ext-link-type="uri" xlink:href="https://pypi.org/project/fdtool/">https://pypi.org/project/fdtool/</ext-link>
            </p>
            <p>
                <bold>Latest source code:</bold> 
                <ext-link ext-link-type="uri" xlink:href="https://github.com/USEPA/FDTool">https://github.com/USEPA/FDTool.git</ext-link>
            </p>
            <p>
                <bold>Source code at time of publication:</bold> 
                <ext-link ext-link-type="uri" xlink:href="https://doi.org/10.5281/zenodo.1442842">https://doi.org/10.5281/zenodo.1442842</ext-link>
                <sup>
                    <xref ref-type="other" rid="FN3">3</xref>
                </sup>
            </p>
            <p>
                <bold>License:</bold> 
                <ext-link ext-link-type="uri" xlink:href="https://creativecommons.org/publicdomain/zero/1.0/legalcode">CC0 1.0 Universal</ext-link>. Module 
                <monospace>FDTool/fdtool/modules/dbschema</monospace> released under a 
                <ext-link ext-link-type="uri" xlink:href="https://raw.githubusercontent.com/USEPA/FDTool/master/fdtool/modules/dbschema/C-FSL-v1.1.txt">modified C-FSL license</ext-link>.</p>
        </sec>
    </body>
    <back>
        <fn-group>
            <fn id="FN1">
                <p>
                    <sup>1</sup>Each attribute 
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub> has a finite domain, written 
                    <italic>dom</italic>(
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>), representing the values that 
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub> can take on. For a subset 
                    <italic>X</italic> = {
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>,&#x2026;,
                    <italic>v</italic>
                    <sub>
                        <italic>j</italic>
                    </sub>} of 
                    <italic>U</italic>, we write 
                    <italic>dom</italic>(
                    <italic>X</italic>) for the Cartesian product of the domains of the individual attributes in 
                    <italic>X</italic>, namely, 
                    <italic>dom</italic>(
                    <italic>X</italic>) = 
                    <italic>dom</italic>(
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>) &#x00d7; &#x2026; &#x00d7; 
                    <italic>dom</italic>(
                    <italic>v</italic>
                    <sub>
                        <italic>j</italic>
                    </sub>) (
                    <xref ref-type="bibr" rid="ref-1">Yao &amp; Hamilton, 2008</xref>). A 
                    <italic>relation</italic> r on 
                    <italic>U</italic>, denoted 
                    <italic>r</italic>(
                    <italic>U</italic>), is a finite set of mappings {
                    <italic>t</italic>
                    <sub>1</sub>,&#x2026;,
                    <italic>t</italic>
                    <sub>
                        <italic>n</italic>
                    </sub>} from 
                    <italic>U</italic> to 
                    <italic>dom</italic>(
                    <italic>U</italic>) with the restriction that for each mapping 
                    <italic>t</italic> &#x2208; 
                    <italic>r</italic>(
                    <italic>U</italic>), 
                    <italic>t</italic>[
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>] must be in 
                    <italic>dom</italic>(
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>), 1 &#x2264; 
                    <italic>i</italic> &#x2264; 
                    <italic>m</italic>, where 
                    <italic>t</italic>[
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>] denotes the value obtained by restricting the mapping 
                    <italic>t</italic> to 
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>. Each mapping 
                    <italic>t</italic> is called a 
                    <italic>tuple</italic> and 
                    <italic>t</italic>(
                    <italic>v</italic>
                    <sub>i</sub>) is called the 
                    <italic>v</italic>
                    <sub>
                        <italic>i</italic>
                    </sub>-value of 
                    <italic>t</italic> (
                    <xref ref-type="bibr" rid="ref-2">Maier, 1983</xref>).</p>
            </fn>
            <fn id="FN2">
                <p>
                    <sup>2</sup>FDTool uses 
                    <xref ref-type="other" rid="S6">Theorem 1</xref> as means to check FDs in the GetFDs module with the 
                    <italic>pandas</italic> data analysis library functions 
                    <italic>nunique()</italic> and 
                    <italic>dropduplicates.count()</italic>.</p>
            </fn>
            <fn id="FN3">
                <p>
                    <sup>3</sup>FDTool saves the closure of candidates at each level before releasing it from memory at levels that follow.</p>
            </fn>
            <fn id="FN4">
                <p>
                    <sup>4</sup>We say that an FD is 
                    <italic>checked</italic> when 
                    <xref ref-type="other" rid="S6">Theorem 1</xref> is used to see if it holds or not (
                    <xref ref-type="bibr" rid="ref-3">Yao 
                        <italic>et al.</italic>, 2002</xref>).</p>
            </fn>
            <fn id="FN5">
                <p>
                    <sup>5</sup>
                    <xref ref-type="other" rid="S4">Definition 5</xref>.</p>
            </fn>
            <fn id="FN6">
                <p>
                    <sup>6</sup>
                    <xref ref-type="other" rid="S6">Theorem 1</xref>.</p>
            </fn>
            <fn id="FN7">
                <p>
                    <sup>7</sup>An FD X &#x2192; 
                    <italic>A</italic> is 
                    <italic>non-trivial</italic> if and only if 
                    <italic>X</italic> &#x2209; 
                    <italic>A</italic> (
                    <xref ref-type="bibr" rid="ref-4">Huhtala 
                        <italic>et al.</italic>, 1999</xref>).</p>
            </fn>
            <fn id="FN8">
                <p>
                    <sup>8</sup>Since 
                    <italic>E</italic> = &#x2205; in this example, we can ignore the argument 
                    <italic>E</italic> in the function 
                    <italic>Prune</italic>(). For simplicity&#x2019;s sake, we ignore the argument 
                    <italic>Closure</italic>.</p>
            </fn>
            <fn id="FN9">
                <p>
                    <sup>9</sup>Closure = {
                    <italic>X</italic>
                    <sup>+</sup> | 
                    <italic>X</italic> &#x2208; 
                    <italic>C</italic>
                    <sub>k</sub> V 
                    <italic>X</italic> &#x2208; 
                    <italic>oneDown</italic> [
                    <italic>C</italic>
                    <sub>k</sub>]}.</p>
            </fn>
            <fn id="FN10">
                <p>
                    <sup>10</sup>Equivalent candidates are stored in 
                    <italic>E</italic>.</p>
            </fn>
            <fn id="FN11">
                <p>
                    <sup>11</sup>All candidates at level 
                    <italic>k</italic> are stored in 
                    <italic>C
                        <sub>k</sub>
                    </italic>.</p>
            </fn>
            <fn id="FN12">
                <p>
                    <sup>12</sup>Assume the left-hand side attribute set 
                    <italic>X</italic>.</p>
            </fn>
            <fn id="FN13">
                <p>
                    <sup>13</sup>Edit 
                    <monospace>FDTool/fdtool/config.py</monospace> prior to building setup with 
                    <monospace>python setup.py install</monospace> to change preset time limit or max 
                    <italic>k</italic>-level.</p>
            </fn>
            <fn id="FN14">
                <p>
                    <sup>14</sup>The data is read in with the Pandas function 
                    <italic>read_csv()</italic>, which is subject to the usual spacing errors associated with reading in delimiter-separated values.</p>
            </fn>
            <fn id="FN15">
                <p>
                    <sup>15</sup>FDTool was tested regularly throughout the implementation process so as to accomodate to changes made to improve runtime and memory behavior.</p>
            </fn>
            <fn id="FN16">
                <p>
                    <sup>16</sup>A set of FDs F is a 
                    <italic>coverage</italic> of another set of FDs 
                    <italic>G</italic> if every FD in 
                    <italic>G</italic> can be inferred from 
                    <italic>F</italic>; i.e., 
                    <italic>G</italic>
                    <sup>+</sup> &#x2286; 
                    <italic>F</italic>
                    <sup>+</sup> (
                    <xref ref-type="bibr" rid="ref-10">Soule, 2014</xref>). 
                    <italic>F</italic> is a 
                    <italic>minimum coverage</italic> of 
                    <italic>G</italic> if 
                    <italic>F</italic> is the smallest set of FDs that covers 
                    <italic>G</italic> (
                    <xref ref-type="bibr" rid="ref-10">Soule, 2014</xref>).</p>
            </fn>
            <fn id="FN17">
                <p>
                    <sup>17</sup>
                    <bold>OS</bold>: Windows 10; 
                    <bold>Installed memory (RAM)</bold>: 256 GB; 
                    <bold>Processor</bold>: Intel Core, 1 CPU; 
                    <bold>Clock speed</bold>: 2.19 GHz; 
                    <bold>Python</bold>: 2.7.12; 
                    <bold>Pandas</bold>: 0.18.1.</p>
            </fn>
        </fn-group>
        <ref-list>
            <ref id="ref-8">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Agrawal</surname>
                            <given-names>R</given-names>
                        </name>

                        <name>
                            <surname>Mannila</surname>
                            <given-names>H</given-names>
                        </name>

                        <name>
                            <surname>Srikant</surname>
                            <given-names>R</given-names>
                        </name>

                        <etal/>
</person-group>:
                    <article-title>Fast discovery of association rules.</article-title>
                    <source>

                        <italic>Advances in knowledge discovery and data mining.</italic>
</source>
                    <year>1996</year>;<volume>12</volume>(<issue>1</issue>):<fpage>307</fpage>&#x2013;<lpage>328</lpage>.
                    <ext-link ext-link-type="uri" xlink:href="https://dl.acm.org/citation.cfm?id=257975">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-7">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Asghar</surname>
                            <given-names>N</given-names>
                        </name>

                        <name>
                            <surname>Ghenai</surname>
                            <given-names>A</given-names>
                        </name>
</person-group>:
                    <article-title>Automatic discovery of functional dependencies and conditional functional dependencies: A comparative study</article-title>.<year>2015</year>.
                    <ext-link ext-link-type="uri" xlink:href="https://pdfs.semanticscholar.org/83f3/60a90c11ae3625793682af0dfb7ab7d84b5d.pdf">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-11">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Buranosky</surname>
                            <given-names>M</given-names>
                        </name>
</person-group>:
                    <article-title>USEPA/FDTool: FDTool (Version v0.1.7).</article-title>
                    <source>

                        <italic>Zenodo.</italic>
</source>
                    <year>2018</year>.
                    <ext-link ext-link-type="uri" xlink:href="http://www.doi.org/10.5281/zenodo.3245414">http://www.doi.org/10.5281/zenodo.3245414</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-9">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Elmasri</surname>
                            <given-names>R</given-names>
                        </name>

                        <name>
                            <surname>Navathe</surname>
                            <given-names>SB</given-names>
                        </name>
</person-group>:
                    <article-title>Database Systems: Models, Languages, Design, and Application Programming</article-title>. Pearson.<year>2011</year>.
                    <ext-link ext-link-type="uri" xlink:href="https://books.google.co.in/books/about/Database_Systems.html?id=NRsCQwAACAAJ">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-4">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Huhtala</surname>
                            <given-names>Y</given-names>
                        </name>

                        <name>
                            <surname>K&#x00e4;rkk&#x00e4;inen</surname>
                            <given-names>J</given-names>
                        </name>

                        <name>
                            <surname>Porkka</surname>
                            <given-names>P</given-names>
                        </name>

                        <etal/>
</person-group>:
                    <article-title>Tane: An efficient algorithm for discovering functional and approximate dependencies.</article-title>
                    <source>

                        <italic>Comput J.</italic>
</source>
                    <year>1999</year>;<volume>42</volume>(<issue>2</issue>):<fpage>100</fpage>&#x2013;<lpage>111</lpage>.
                    <pub-id pub-id-type="doi">10.1093/comjnl/42.2.100</pub-id>
                </mixed-citation>
            </ref>
            <ref id="ref-2">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Maier</surname>
                            <given-names>D</given-names>
                        </name>
</person-group>:
                    <article-title>Theory of Relational Databases.</article-title>Computer Science Pr.<year>1983</year>.
                    <ext-link ext-link-type="uri" xlink:href="https://dl.acm.org/citation.cfm?id=1097039">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-6">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Papenbrock</surname>
                            <given-names>T</given-names>
                        </name>

                        <name>
                            <surname>Ehrlich</surname>
                            <given-names>J</given-names>
                        </name>

                        <name>
                            <surname>Marten</surname>
                            <given-names>J</given-names>
                        </name>

                        <etal/>
</person-group>:
                    <article-title>Functional dependency discovery: An experimental evaluation of seven algorithms.</article-title>
                    <source>

                        <italic>Proc VLDB Endow.</italic>
</source>
                    <year>2015</year>;<volume>8</volume>(<issue>10</issue>):<fpage>1082</fpage>&#x2013;<lpage>1093</lpage>.
                    <pub-id pub-id-type="doi">10.14778/2794367.2794377</pub-id>
                </mixed-citation>
            </ref>
            <ref id="ref-5">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Ramakrishnan</surname>
                            <given-names>R</given-names>
                        </name>

                        <name>
                            <surname>Gehrke</surname>
                            <given-names>J</given-names>
                        </name>
</person-group>:
                    <article-title>Database Management Systems.</article-title>McGraw-Hill, Inc., New York, NY, USA, 2nd edition,<year>2000</year>.
                    <ext-link ext-link-type="uri">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-10">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Soule</surname>
                            <given-names>R</given-names>
                        </name>
</person-group>:
                    <article-title>Functional dependencies and finding a minimal cover</article-title>.<year>2014</year>.
                    <ext-link ext-link-type="uri" xlink:href="http://www.inf.usi.ch/faculty/soule/teaching/2014-spring/cover.pdf">Reference Source</ext-link>
                </mixed-citation>
            </ref>
            <ref id="ref-1">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Yao</surname>
                            <given-names>H</given-names>
                        </name>

                        <name>
                            <surname>Hamilton</surname>
                            <given-names>HJ</given-names>
                        </name>
</person-group>:
                    <article-title>Mining functional dependencies from data.</article-title>
                    <source>

                        <italic>Data Min Knowl Discov.</italic>
</source>
                    <year>2008</year>;<volume>16</volume>(<issue>2</issue>):<fpage>197</fpage>&#x2013;<lpage>219</lpage>.
                    <pub-id pub-id-type="doi">10.1007/s10618-007-0083-9</pub-id>
                </mixed-citation>
            </ref>
            <ref id="ref-3">
                <mixed-citation publication-type="journal">
                    <person-group person-group-type="author">

                        <name>
                            <surname>Yao</surname>
                            <given-names>H</given-names>
                        </name>

                        <name>
                            <surname>Hamilton</surname>
                            <given-names>H</given-names>
                        </name>

                        <name>
                            <surname>Butz</surname>
                            <given-names>C</given-names>
                        </name>
</person-group>:
                    <article-title>Fd_mine: Discovering functional dependencies in a database using equivalences</article-title>.<year>2002</year>.
                    <pub-id pub-id-type="doi">10.1109/ICDM.2002.1184040</pub-id>
                </mixed-citation>
            </ref>
        </ref-list>
    </back>
    <sub-article article-type="ref-report" id="report46574">
        <front-stub>
            <article-id pub-id-type="doi">10.5256/f1000research.18017.r46574</article-id>
            <title-group>
                <article-title>Reviewer response for version 1</article-title>
            </title-group>
            <contrib-group>
                <contrib contrib-type="author">
                    <name>
                        <surname>Mukherjee</surname>
                        <given-names>Sayan</given-names>
                    </name>
                    <xref ref-type="aff" rid="r46574a1">1</xref>
                    <role>Referee</role>
                    <uri content-type="orcid">https://orcid.org/0000-0002-6715-3920</uri>
                </contrib>
                <aff id="r46574a1">
                    <label>1</label>Department of Statistical Science, Duke University, Durham, NC, USA</aff>
            </contrib-group>
            <author-notes>
                <fn fn-type="conflict">
                    <p>
                        <bold>Competing interests: </bold>No competing interests were disclosed.</p>
                </fn>
            </author-notes>
            <pub-date pub-type="epub">
                <day>29</day>
                <month>4</month>
                <year>2019</year>
            </pub-date>
            <permissions>
                <copyright-statement>Copyright: &#x00a9; 2019 Mukherjee S</copyright-statement>
                <copyright-year>2019</copyright-year>
                <license xlink:href="http://creativecommons.org/licenses/by/4.0/">
                    <license-p>This is an open access peer review report distributed under the terms of the Creative Commons Attribution Licence, which permits unrestricted use, distribution, and reproduction in any medium, provided the original work is properly cited.</license-p>
                </license>
            </permissions>
            <related-article ext-link-type="doi" id="relatedArticleReport46574" related-article-type="peer-reviewed-article" xlink:href="10.12688/f1000research.16483.1"/>
            <custom-meta-group>
                <custom-meta>
                    <meta-name>recommendation</meta-name>
                    <meta-value>approve</meta-value>
                </custom-meta>
            </custom-meta-group>
        </front-stub>
        <body>
            <p>This paper outlines in detail&#x00a0;FDTool: a Python application to mine for functional dependencies. The paper is about developing a database tool that improves FD Mine a previous tool for functional dependencies</p>
            <p> </p>
            <p> The definitions, problem statement and explanations in this paper are well written and clear. The authors also provide a good comparison of several functional dependence discovery algorithms.&#x00a0;</p>
            <p> </p>
            <p> In my opinion, it would be nice to have the experimental results and summary&#x00a0;in some more detail. Also since the CARES data is not public it would be nice to have some results on available data.</p>
            <p>Are the conclusions about the tool and its performance adequately supported by the findings presented in the article?</p>
            <p>Yes</p>
            <p>Is the rationale for developing the new software tool clearly explained?</p>
            <p>Yes</p>
            <p>Is the description of the software tool technically sound?</p>
            <p>Yes</p>
            <p>Are sufficient details of the code, methods and analysis (if applicable) provided to allow replication of the software development and its use by others?</p>
            <p>Partly</p>
            <p>Is sufficient information provided to allow interpretation of the expected output datasets and any results generated using the tool?</p>
            <p>Yes</p>
            <p>Reviewer Expertise:</p>
            <p>Statistical and computation methods.a</p>
            <p>I confirm that I have read this submission and believe that I have an appropriate level of expertise to confirm that it is of an acceptable scientific standard.</p>
        </body>
    </sub-article>
    <sub-article article-type="ref-report" id="report39685">
        <front-stub>
            <article-id pub-id-type="doi">10.5256/f1000research.18017.r39685</article-id>
            <title-group>
                <article-title>Reviewer response for version 1</article-title>
            </title-group>
            <contrib-group>
                <contrib contrib-type="author">
                    <name>
                        <surname>Hamilton</surname>
                        <given-names>Howard J.</given-names>
                    </name>
                    <xref ref-type="aff" rid="r39685a1">1</xref>
                    <role>Referee</role>
                </contrib>
                <contrib contrib-type="author">
                    <name>
                        <surname>Shil</surname>
                        <given-names>Shubhashis</given-names>
                    </name>
                    <xref ref-type="aff" rid="r39685a2">2</xref>
                    <role>Co-referee</role>
                </contrib>
                <aff id="r39685a1">
                    <label>1</label>Department of Computer Science, University of Regina, Regina, SK, Canada</aff>
                <aff id="r39685a2">
                    <label>2</label>University of Regina, Regina, SK, Canada</aff>
            </contrib-group>
            <author-notes>
                <fn fn-type="conflict">
                    <p>
                        <bold>Competing interests: </bold>No competing interests were disclosed.</p>
                </fn>
            </author-notes>
            <pub-date pub-type="epub">
                <day>10</day>
                <month>12</month>
                <year>2018</year>
            </pub-date>
            <permissions>
                <copyright-statement>Copyright: &#x00a9; 2018 Hamilton HJ and Shil S</copyright-statement>
                <copyright-year>2018</copyright-year>
                <license xlink:href="http://creativecommons.org/licenses/by/4.0/">
                    <license-p>This is an open access peer review report distributed under the terms of the Creative Commons Attribution Licence, which permits unrestricted use, distribution, and reproduction in any medium, provided the original work is properly cited.</license-p>
                </license>
            </permissions>
            <related-article ext-link-type="doi" id="relatedArticleReport39685" related-article-type="peer-reviewed-article" xlink:href="10.12688/f1000research.16483.1"/>
            <custom-meta-group>
                <custom-meta>
                    <meta-name>recommendation</meta-name>
                    <meta-value>approve</meta-value>
                </custom-meta>
            </custom-meta-group>
        </front-stub>
        <body>
            <p>The article is well-structured and well-written. It contains nice presentations of appropriate definitions, theorems, algorithms, examples, and use-cases.</p>
            <p> The article has 
                <bold>clear contributions</bold>:</p>
            <p> </p>
            <p> In the 
                <bold>theory</bold> part: It enhances the FD_Mine algorithm by improving performance and automating typical processes.</p>
            <p> </p>
            <p> In the 
                <bold>implementation</bold> part: The authors re-implement the FD_Mine algorithm, which is otherwise not publicly available as a software tool.</p>
            <p> </p>
            <p> In the 
                <bold>experiment</bold> part: The authors apply FDTool to 12 datasets of different dimensions.</p>
            <p> </p>
            <p> 
                <bold>Findings</bold>: The effect of the attributes is greater than the records on the runtime and memory costs of the FDTool.</p>
            <p> &#x00a0;&#x00a0;&#x00a0;&#x00a0;&#x00a0;&#x00a0;&#x00a0;&#x00a0;&#x00a0;</p>
            <p> 
                <bold>Additional contributions</bold>:</p>
            <p> </p>
            <p> The article clearly describes the features of the FDTool, such as its usage and execution. It also depicts future research opportunities with respect to the further development of the FDTool.</p>
            <p> 
                <bold>Major Comment:</bold>
            </p>
            <p> </p>
            <p> In the abstract, it says, &#x201c;We conclude that FD_Mine is the most efficient FD discovery algorithm when applied to datasets with many rows (&gt; 100,000 rows) and few columns (&lt; 14 columns).&#x201d; The word &#x201c;conclude&#x201d; does not seem appropriate here. If this result indeed follows from your research, please explain how the results shown in Table 2 support this claim with respect to all datasets shown in the table [This explanation could be added in the experimental results or experimental summary section]. However, if the conclusion is in fact being taken from Papenbrock, then wording might be adjusted to &#x201c;Previous research established that FD_Mine &#x2026;.&#x201d; You may want to state your conclusions about your software tool.</p>
            <p> 
                <bold>Minor corrections:</bold>
            </p>
            <p> </p>
            <p> Please use either "
                <bold>FD_Mine</bold>" or "
                <bold>FD Mine</bold>" everywhere. The original paper had FD_Mine.</p>
            <p> </p>
            <p> Please use same format (comma or no comma) for large numbers [e.g. &#x201c;the row count ranges from 
                <bold>42,369</bold> to 
                <bold>8,201,636</bold>&#x201d; in the use cases section versus &#x201c;AllLabs dataset (
                <bold>1294106</bold>&#x201d; and &#x201c;AllLabs has&#x00a0; 
                <bold>5110</bold> arrows in its powerset lattice&#x201d; in the experimental summary]. Also please check the experimental results section.</p>
            <p> </p>
            <p> In Definition 2, please correct &#x201c;
                <bold>i 1&#x2260; j</bold>&#x201d;, presumably to &#x201c;i &#x2260; j&#x201d;.</p>
            <p> </p>
            <p> In the text immediately after Definition 6, please change &#x201c;
                <bold>determines equivalent attribute sets with</bold>&#x201d; to &#x201c;determines attribute sets equivalent to&#x201d;.</p>
            <p> </p>
            <p> In the first line of the closure section, please change &#x201c;
                <bold>lead</bold>&#x201d; to &#x201c;led&#x201d;.</p>
            <p> </p>
            <p> In the future development section, please remove the extra "the" from "A formal proof of 
                <bold>the the</bold> dbschema operations is also desired".</p>
            <p> </p>
            <p> Table 1 has no title. 
                <bold>Please give a title for Table 1.</bold>
            </p>
            <p> </p>
            <p> Table 2 shows 11 datasets but the table title [and the description in the experimental results section] mentions 10 datasets. 
                <bold>Could you please correct this inconsistency.</bold>
            </p>
            <p>Are the conclusions about the tool and its performance adequately supported by the findings presented in the article?</p>
            <p>Partly</p>
            <p>Is the rationale for developing the new software tool clearly explained?</p>
            <p>Yes</p>
            <p>Is the description of the software tool technically sound?</p>
            <p>Yes</p>
            <p>Are sufficient details of the code, methods and analysis (if applicable) provided to allow replication of the software development and its use by others?</p>
            <p>Yes</p>
            <p>Is sufficient information provided to allow interpretation of the expected output datasets and any results generated using the tool?</p>
            <p>Yes</p>
            <p>Reviewer Expertise:</p>
            <p>knowledge discovery, data mining, machine learning</p>
            <p>We confirm that we have read this submission and believe that we have an appropriate level of expertise to confirm that it is of an acceptable scientific standard.</p>
        </body>
    </sub-article>
</article>

# Machine Learning Lab (`MLlab`)

Laboratory experiments for Machine Learning using Python, covering core scientific libraries, data preprocessing, and exploratory data analysis (EDA) with visualization.

---

## Directory Structure

```text
MLlab/
├── README.md                  # Documentation for MLlab experiments
├── exp1/
│   ├── exp1.ipynb             # Exp 1: ML environment setup & Linear Regression on NIFTY 50 data
│   └── exp1(2).ipynb          # Exp 1 (Part 2): Intro to NumPy arrays & Pandas DataFrames
├── exp2/
│   └── exp2.ipynb             # Exp 2: Data preprocessing on the Titanic dataset
├── exp3/
│   └── exp3.ipynb             # Exp 3: EDA, correlations, outliers, & feature relevance on Iris
└── data/                      # Local datasets (gitignored, e.g., NIFTY 50_5minute.csv)
```

---

## Setup & Environment

Each notebook uses Python 3 with the standard data science stack:

```bash
# From the MLlab directory
python3 -m venv .venv
source .venv/bin/activate      # On Windows: .venv\Scripts\activate

pip install numpy pandas matplotlib seaborn scikit-learn ipykernel
```

Select the `.venv` Python kernel when opening any `.ipynb` file in Jupyter or VS Code.

---

## Quick Reference

| Experiment | Notebook | Dataset | Key Topics |
|---|---|---|---|
| **Experiment 1** | [`exp1/exp1.ipynb`](./exp1/exp1.ipynb) | `NIFTY 50_5minute.csv` | NumPy, Pandas, Matplotlib, Scikit-learn (`LinearRegression`) |
| **Experiment 1 (Part 2)** | [`exp1/exp1(2).ipynb`](./exp1/exp1(2).ipynb) | In-memory sample data | NumPy array statistics, Pandas DataFrame creation |
| **Experiment 2** | [`exp2/exp2.ipynb`](./exp2/exp2.ipynb) | Titanic (`seaborn`) | Missing value handling, one-hot encoding, Min-Max & Z-score scaling |
| **Experiment 3** | [`exp3/exp3.ipynb`](./exp3/exp3.ipynb) | Iris (`sklearn.datasets`) | Correlation heatmap, boxplots, IQR outlier detection, histograms, feature relevance |

---

## Experiment Summaries

### Experiment 1: Python ML Environment & Core Libraries
- **Notebooks:** [`exp1/exp1.ipynb`](./exp1/exp1.ipynb), [`exp1/exp1(2).ipynb`](./exp1/exp1(2).ipynb)
- **Objective:** Set up a Python-based ML environment and explore `numpy`, `pandas`, `matplotlib`, and `scikit-learn`.
- **Highlights (`exp1.ipynb`):**
  - Load and inspect `NIFTY 50_5minute.csv` using `pandas`.
  - Compute summary statistics (`mean`, `std`, `min`, `max`) on closing prices using `numpy`.
  - Plot closing prices and actual-vs-predicted scatter plots using `matplotlib`.
  - Train a `LinearRegression` model predicting `close` from `open`, `high`, and `low`, and evaluate with `mean_squared_error` and `r2_score`.
- **Highlights (`exp1(2).ipynb`):**
  - Demonstrate basic `numpy` array aggregations and `pandas` DataFrame construction.

---

### Experiment 2: Data Preprocessing on the Titanic Dataset
- **Notebook:** [`exp2/exp2.ipynb`](./exp2/exp2.ipynb)
- **Objective:** Clean, encode, and scale real-world tabular data for machine learning.
- **Steps Implemented:**
  1. **Load Dataset:** Load Titanic via `sns.load_dataset('titanic')` and inspect data types and missing counts.
  2. **Handle Missing Values:** Drop `deck` (>77% missing), impute `age` with the median, and impute `embarked` and `embark_town` with the mode.
  3. **Encode Categorical Features:** Apply one-hot encoding with `pd.get_dummies(..., drop_first=True, dtype=int)` and convert boolean columns to integers.
  4. **Normalization:** Scale numerical features (`pclass`, `age`, `sibsp`, `parch`, `fare`) to `[0, 1]` using `MinMaxScaler`.
  5. **Standardization:** Scale numerical features to zero mean and unit variance using `StandardScaler`.

---

### Experiment 3: Exploratory Data Analysis and Visualization
- **Notebook:** [`exp3/exp3.ipynb`](./exp3/exp3.ipynb)
- **Objective:** Conduct EDA and visualization to identify correlations, outliers, and relevant features on the Iris dataset.
- **Steps Implemented:**
  1. **Import & Load:** Load the Iris dataset via `load_iris()` (`150` rows, `5` columns including `target`).
  2. **Dataset Inspection:** Check `.shape`, `.columns`, `.info()`, `.describe()`, and `.isnull().sum()` (no missing values).
  3. **Correlation Analysis:** Compute `df.corr()` and visualize with a `seaborn` heatmap.
  4. **Visual Outlier Detection:** Plot boxplots for all numerical features.
  5. **IQR Outlier Detection:** Flag values outside `[Q1 - 1.5 * IQR, Q3 + 1.5 * IQR]` (`sepal width (cm)` shows 4 outliers; other features show 0).
  6. **Feature Distributions:** Plot histograms (`df.hist(figsize=(12, 8), bins=15)`) for all columns.
  7. **Feature Relevance:** Rank features by absolute correlation with `target` (`petal width (cm)`: `0.9565`, `petal length (cm)`: `0.9490`, `sepal length (cm)`: `0.7826`, `sepal width (cm)`: `-0.4267`) and visualize with a horizontal bar chart.
